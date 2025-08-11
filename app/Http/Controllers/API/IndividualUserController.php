<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Mail\PurchasedMail;
use App\Mail\PurchasedMailIndividual;
use App\Models\Marker;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Organization;
use App\Models\SubscribedPlan;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class IndividualUserController extends BaseController
{

    private $stripe;
    public function __construct() {
        ini_set('max_execution_time', 60000);
        $this->stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
    }

    public function subscribePlan(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'payment_method' => 'required',
            'plan_id' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError('validation errors'.$validator->errors(),422);
        }
       try {
            $memberCount = $request->member_count ?? 1;
            $customer = $this->stripe->customers->create([
                'email' => $request->email,
                'name' => $request->name,
            ]);

            $this->stripe->paymentMethods->attach(
                $request->payment_method,
                ['customer' => $customer->id]
            );

            $this->stripe->customers->update($customer->id, [
                'invoice_settings' => [
                    'default_payment_method' => $request->payment_method,
                ],
            ]);

            $plan = SubscriptionPlan::where("plan_product_id",$request->plan_id);
            if(!$plan->exists()){
                return $this->sendError('Subscription Plan not found.');
            }
            $plan = $plan->first();
            $items = [
                [
                    'price' => $request->plan_id,
                    'quantity' => $memberCount,
                ],
            ];

            $subscription = $this->stripe->subscriptions->create([
                'customer' => $customer->id,
                'items' => $items,
                'expand' => ['latest_invoice.payment_intent'],
            ]);
            $user = User::findOrFail($request->user_id);

            $order = Order::create([
                'user_id' => $request->user_id,
                'organization_id' => $user->organization_id,
                'invoice_no' => $subscription->latest_invoice->number ?? null,
                'total_amount' => $subscription->latest_invoice->amount_due / 100,
                'payment_type' => 'stripe',
            ]);

            $orderDetail = OrderDetail::create([
                'order_id' => $order->id,
                'subscription_plan_id' => $request->plan_id,
                'quantity' => $memberCount,
                'amount' => $subscription->latest_invoice->amount_due / 100,
                'st_subscription_id' => $subscription->id,
            ]);

            $expairy= Carbon::parse($subscription->current_period_end)->format('Y-m-d');

            $subscribedPlan = SubscribedPlan::create([
                'user_id' => $request->user_id,
                'organization_id' => $user->organization_id,
                'subscription_plan_id' => $request->plan_id,
                'expaiy_at' => $expairy, // Expiry date from Stripe
            ]);

            $organization = Organization::findOrFail($user->organization_id);
            $organization->update([
                'cid_stripe' => $customer->id,
                'expires_at' => $expairy,
                'plan_id' => $request->plan_id
            ]);
            $amount = $order->total_amount;
            $currency = $plan->currency;
            $plan_name = $plan->name;
            $folder = "uploaded/invoices/";
            // Step 7: Generate PDF Invoice
            $uploadDirectory = public_path($folder);
            if (!file_exists($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }
            $pdf = Pdf::loadView('invoice', ['user' => $user,'invoice'=> $subscription->latest_invoice->number,'expairy'=> $expairy,'date'=> $order->created_at,'plan'=> $plan_name,'currency'=> $currency,'amount'=> $amount]);
            $pdfPath = $folder."{$subscription->latest_invoice->number}.pdf";
            $pdf->save($pdfPath);
            // Step 8: Save invoice URL in the order
            $order->update(['invoice_url' => $pdfPath]);
            Mail::to($user->email)->send(new PurchasedMailIndividual($user,$subscription->latest_invoice->number,$expairy,$order->created_at,$plan_name,$currency,$amount));

            $response = [
                'user' => $user,
                'subscribed_plans' => $subscribedPlan,
                'organization' => $organization,
                'subscription' => $orderDetail
            ];
            return $this->sendResponse($response, 'User subscribed successfully.');

        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(),[],400);
        }
   }

   public function markers(Request $request){
        $user = $request->user();

        if ($user->is_admin == 1) {
            $userIds = $user->findIndidualMembers()->pluck('id')->toArray();
        } else {
            $userIds = [$user->id];
        }
        $markers = Marker::with([
                'user',
                'note',
                'links',
                'todo',
                'comments',
                'hazards',
                'images'
            ])
            ->whereIn('user_id', $userIds)
            ->get();

        return $this->sendResponse($markers,'Markers retrieved successfully');

   }
}
