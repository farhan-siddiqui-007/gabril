<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use stripe\Stripe;
use stripe\Subscription;
use App\Models\SubscriptionPlan;

class SubscriptionPlanController extends BaseController
{
private $stripe;
   public function __construct() {
    ini_set('max_execution_time', 60000);
   $this->stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
   }
   public function createPayment(Request $request)
   {
       return response()->json([
           'clientSecret' => config('services.stripe.secret'),
           'clientKey' => config('services.stripe.key'),
       ]);
   }
   public function createPaymentIntent(Request $request)
   {
    $customer = $this->stripe->customers->create([
        'email' => $request->email,  // Assuming you're passing the user's email
        'name' => $request->name,    // Assuming you're passing the user's name
        'payment_method' => $request->payment_method,
        'invoice_settings' => [
            'default_payment_method' => $request->payment_method,
        ],
    ]);
  // Create a subscription for the customer
  $items = [
    ['price' => $request->plan_id], // Main plan ID
];
// Check if there are any addon plans and add them to the items array
if (!empty($request->addon) && is_array($request->addon)) {
    foreach ($request->addon as $addonPlanId) {
        $items[] = ['price' => $addonPlanId]; // Add each addon plan ID to items
    }
}
// Create Subscription for the customer with main plan and addons
$subscription = $this->stripe->subscriptions->create([
    'customer' => $customer->id,  // The ID of the customer you just created
    'items' => $items,  // Main plan and addons
    'expand' => ['latest_invoice.payment_intent'],  // Expand to get payment intent
]);

// Optionally, you can return the subscription or save it to your database
return response()->json($subscription);
   }
    function plan() {

        $plans = $this->stripe->plans->all();
        $response = [];
        foreach ($plans->data as $key => $planData) {
            $productDetails = $this->stripe->products->retrieve($planData->product, []);
            $planData['product_details'] = $productDetails;
            $plan = SubscriptionPlan::updateOrCreate(
                [
                    'plan_product_id' => $planData->id,  // Directly using Stripe Plan ID
                    'product_product_id' => $productDetails->id,  // Directly using Stripe Product ID
                ],
                [
                    'name' => $productDetails->name ?? null,  // Directly using Product name
                    'plan_type' => $productDetails->unit_label ?? 'plan',  // Plan type based on unit_label or default to 'plan'
                    'description' => $productDetails->description ?? null,  // Product description
                    'details' => json_encode($productDetails),  // Store product details as JSON
                    'status' => $planData->active ? 'active' : 'inactive',  // Active status
                    'livemode' => $planData->livemode ? 'live' : 'test',  // Livemode status
                    'amount' => $planData->amount/100,  // Directly using Plan amount
                    'currency' => $planData->currency,  // Directly using Currency (e.g., USD)
                    'interval' => $planData->interval,  // Billing interval (e.g., 'month')
                ]
            );
            $response[] = $plan;
            // Add the result of this operation to the response array
            // $response[] = [
            //     'plan_product_id' => $planData->id,
            //     'plan' => $plan,
            //     'product_name' => $productDetails->name ?? 'N/A',
            //     'status' => $planData->active ? 'updated' : 'created',
            // ];
        }
        return response()->json([
            // 'message' => 'All Stripe plans have been processed successfully.',
            'plans' => $response
        ]);
    }

    function subscribe() {
        $subscribes = $this->stripe->subscriptions->all();

            $response[] = [$subscribes];
            // Add the result of this operation to the response array
            // $response[] = [
            //     'plan_product_id' => $planData->id,
            //     'plan' => $plan,
            //     'product_name' => $productDetails->name ?? 'N/A',
            //     'status' => $planData->active ? 'updated' : 'created',
            // ];
        // }

        // Return a response with the details of each processed plan
        return response()->json([
            // 'message' => 'All Stripe plans have been processed successfully.',
            'plans' => $response
        ]);
    }
}
