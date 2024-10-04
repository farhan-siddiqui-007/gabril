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
       try {
           // Step 1: Create a customer
           $customer = $this->stripe->customers->create([
               'email' => $request->email,  // User's email
               'name' => $request->name,    // User's name
           ]);

           // Step 2: Attach payment method to the customer
           $this->stripe->paymentMethods->attach(
               $request->payment_method,  // Payment method ID from Stripe
               ['customer' => $customer->id]
           );

           // Step 3: Set the default payment method for the customer
           $this->stripe->customers->update($customer->id, [
               'invoice_settings' => [
                   'default_payment_method' => $request->payment_method,
               ],
           ]);

           // Step 4: Create items for the subscription (main plan + addons if any)
           $items = [
               ['price' => $request->plan_id], // Main plan ID
           ];

           // Add any addons to the subscription items
           if (!empty($request->addon) && is_array($request->addon)) {
               foreach ($request->addon as $addonPlanId) {
                   $items[] = ['price' => $addonPlanId];  // Add each addon plan ID
               }
           }

           // Step 5: Create the subscription for the customer
           $subscription = $this->stripe->subscriptions->create([
               'customer' => $customer->id,    // Customer ID
               'items' => $items,              // Subscription items (plan + addons)
               'expand' => ['latest_invoice.payment_intent'],  // Get payment intent
           ]);

           return response()->json([
            'success' => true,
            'subscription' => $subscription
        ], 200);
       } catch (\Exception $e) {
           // Handle and return any errors from Stripe
           return response()->json([
               'error' => $e->getMessage(),
           ], 400);
       }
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
