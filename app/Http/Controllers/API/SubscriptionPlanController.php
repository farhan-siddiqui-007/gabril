<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use stripe\Stripe;
use stripe\Subscription;
use App\Models\SubscriptionPlan;

class SubscriptionPlanController extends BaseController
{
    // function plan() {
    //     ini_set('max_execution_time', 60000);
    // $data =[];
    // $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
    // $plans = $stripe->plans->all();
    // foreach ($plans as $key => $plan) {
    //     $product = $stripe->products->retrieve($plan->product, []);
    //     $plan['product_details'] = $product;
    //     $data[] =$plan;
    //     $plan = SubscriptionPlan::updateOrCreate(
    //         [
    //             'plan_product_id' => $planId,  // Check for existing record by plan_product_id
    //             'product_product_id' => $productId,  // Check for existing record by product_product_id
    //         ],
    //         [
    //             'name' => $productDetails['name'] ?? null,  // Name of the product
    //             'plan_type' => $planType,  // Plan type based on logic (unit_label or 'plan')
    //             'description' => $productDetails['description'] ?? null,  // Plan description
    //             'details' => json_encode($productDetails),  // Store product details as JSON
    //             'status' => $planData['active'] ? 'active' : 'inactive',  // Plan status based on active flag
    //             'livemode' => $planData['livemode'] ? 'live' : 'test',  // Livemode status
    //             'amount' => $amount,  // Plan amount
    //             'currency' => $currency,  // Plan currency (e.g., USD)
    //             'interval' => $interval,  // Billing interval (e.g., month)
    //         ]
    //     );
    // }
    // // $a =1;
    // // while ($a > 0) {

    // // }
    // // $product = $stripe->products->retrieve('price_1Q3Fd9Ft7za7Ou7755DIrJzS', []);


    // // $products = $stripe->products->all();
    // // $customers = $stripe->customers->all();
    // return response()->json([$data]);
    // }
    function plan() {
        ini_set('max_execution_time', 60000);
        $stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
        $plans = $stripe->plans->all();
        $response = [];
        foreach ($plans->data as $key => $planData) {
            $productDetails = $stripe->products->retrieve($planData->product, []);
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
            $response[] = [$plan];
            // Add the result of this operation to the response array
            // $response[] = [
            //     'plan_product_id' => $planData->id,
            //     'plan' => $plan,
            //     'product_name' => $productDetails->name ?? 'N/A',
            //     'status' => $planData->active ? 'updated' : 'created',
            // ];
        }

        // Return a response with the details of each processed plan
        return response()->json([
            // 'message' => 'All Stripe plans have been processed successfully.',
            'plans' => $response
        ]);
    }

}
