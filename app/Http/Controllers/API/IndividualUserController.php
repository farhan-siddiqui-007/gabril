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
            'user_id' => 'required',
            'email' => 'required',
            'payment_method' => 'required',
            'plan_id' => 'required',
            'member_count'   => 'required|integer|min:1|max:5'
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

    public function upgradeOrDowngradeSubscription(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'member_count' => 'required|integer|min:1|max:5',
            // 'payment_method' => 'required|nullable',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation errors: ' . $validator->errors(), 422);
        }

        try {
            $user = $request->user();
            $organization = $user->organization;

            $latestOrderDetail = OrderDetail::whereHas('order', function ($q) use ($organization) {
                $q->where('organization_id', $organization->id);
            })->latest()->first();

            if($request->member_count == $latestOrderDetail->quantity) //check if same member quantity
            {
                return $this->sendError('You are already subscribed with '.$request->member_count.' member plan', [], 403);

            }
            elseif($request->member_count < $latestOrderDetail->quantity) //check if downgrading
            {
                $allMembersCount = User::where('organization_id', $user->organization_id)->count();
                // Check if member limit exceeded alreadt
                if ($allMembersCount > $request->member_count) {
                    $diff = $latestOrderDetail->quantity-$request->member_count;
                    return $this->sendError('Member Limit Exceeded: Before donwgrading please remove any '.$diff.' member.', [], 403);
                }
            }

            if (!$latestOrderDetail || !$latestOrderDetail->st_subscription_id) {
                return $this->sendError('No active subscription found.', 404);
            }

            $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
            $subscription = $stripe->subscriptions->retrieve($latestOrderDetail->st_subscription_id);

            $subscriptionItemId = $subscription->items->data[0]->id;

            if ($request->payment_method) {

                // Attach to customer
                $stripe->paymentMethods->attach(
                    $request->payment_method,
                    ['customer' => $organization->cid_stripe]
                );

                // Set as default
                $stripe->customers->update($organization->cid_stripe, [
                    'invoice_settings' => [
                        'default_payment_method' => $request->payment_method,
                    ],
                ]);
            }

           $updatedSubscription = $stripe->subscriptions->update(
                $subscription->id,
                [
                    'items' => [
                        [
                            'id' => $subscriptionItemId,
                            'quantity' => $request->member_count,
                        ]
                    ],
                    'proration_behavior' => 'create_prorations',
                    'expand' => ['latest_invoice'],
                ]
            );


            $planId = $latestOrderDetail->subscription_plan_id;
            $plan = SubscriptionPlan::where('plan_product_id', $planId)->first();

            $order = Order::create([
                'user_id' => $user->id,
                'organization_id' => $user->organization_id,
                'invoice_no' => $updatedSubscription->latest_invoice->number ?? null,
                'total_amount' => ($plan->amount * $request->member_count),
                'payment_type' => 'stripe',
            ]);

            $orderDetail = OrderDetail::create([
                'order_id' => $order->id,
                'subscription_plan_id' => $planId,
                'quantity' => $request->member_count,
                'amount' => ($plan->amount * $request->member_count),
                'st_subscription_id' => $updatedSubscription->id,
            ]);

            $expairy= Carbon::parse($updatedSubscription->current_period_end)->format('Y-m-d');

            $subscribedPlan = SubscribedPlan::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'organization_id' => $organization->id,
                ],
                [
                    'expiry_at' => $expairy,
                ]
            );

            $organization->update([
                'expires_at' => $expairy,
            ]);

          // Get pending proration invoice items
            $pendingItems = $stripe->invoiceItems->all([
                'customer' => $organization->cid_stripe,
                'pending' => true,
            ]);

            $prorationLines = [];
            $totalAmount = 0;
            foreach ($pendingItems->data as $item) {
                $prorationLines[] = [
                    'description' => $item->description,
                    'unit_amount' => $item->unit_amount / 100,
                    'quantity' => $item->quantity,
                    'total' => $item->amount / 100,
                ];
                $totalAmount += $item->amount;
            }

            // Get next invoice to show total & date
            $nextInvoice = $stripe->invoices->upcoming([
                'customer' => $organization->cid_stripe,
            ]);
            $nextBillingDate = \Carbon\Carbon::createFromTimestamp($nextInvoice->next_payment_attempt)->format('Y-m-d');
            $nextInvoiceAmount = $nextInvoice->amount_due / 100;

            // Generate PDF
            $folder = "uploaded/invoices/";
            $uploadDirectory = public_path($folder);
            if (!file_exists($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }

            $pdf = Pdf::loadView('proration-invoice', [
                'user' => $user,
                'invoice'=> $updatedSubscription->latest_invoice->number,
                'date'=> $order->created_at,
                'plan' => $plan,
                'lines' => $prorationLines,
                'total' => $totalAmount / 100,
                'nextInvoiceAmount' => $nextInvoiceAmount,
                'nextBillingDate' => $nextBillingDate,
            ]);
            $pdfPath = $folder . time() . '-' . $updatedSubscription->latest_invoice->number . ".pdf";
            // $pdfPath = $folder.time()."{$updatedSubscription->latest_invoice->number}.pdf";
            $pdf->save($pdfPath);

            $order->update(['invoice_url' => $pdfPath]);

            $response = [
                'user' => $user,
                'subscribed_plans' => $subscribedPlan,
                'organization' => $organization,
                'subscription' => $orderDetail
            ];

            return $this->sendResponse($response, 'User subscription updated.');

        } catch (\Exception $e) {
            return $this->sendError($e->getMessage(),[],400);
        }
    }


   public function markers(Request $request){
        $user = $request->user();

        if ($user->is_admin == 1) {
            $userIds = $user->findIndidualMembers()->pluck('id')->toArray();
            $userIds[] = $user->id;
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
