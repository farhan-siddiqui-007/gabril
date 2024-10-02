<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use stripe\Stripe;
use stripe\Subscription;
use App\Models\SubscriptionPlan;

/**
 * @OA\Tag(
 *     name="Subscription Plans",
 *     description="API Endpoints for managing subscription plans"
 * )
 */
class SubscriptionPlanController extends BaseController
{
private $stripe;
   public function __construct() {
    ini_set('max_execution_time', 60000);
   $this->stripe = new \Stripe\StripeClient(config('services.stripe.secret'));
   }
    /**
     * @OA\Post(
     *     path="/api/sync/plan",
     *     operationId="getPlans",
     *     tags={"Subscription Plans"},
     *     summary="Retrieve all subscription plans from Stripe",
     *     @OA\Response(
     *         response=200,
     *         description="All subscription plans retrieved successfully.",
     *         @OA\Property(property="plans"),
     *
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error.",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="message",
     *                 type="string",
     *                 example="An error occurred while retrieving plans."
     *             )
     *         )
     *     )
     * )
     */
    public function createPaymentIntent(Request $request)
    {
        return response()->json([
            'clientSecret' => config('services.stripe.secret'),
            'clientKey' => config('services.stripe.key'),
        ]);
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
/**
     * @OA\Get(
     *     path="/api/subscriptions",
     *     operationId="getSubscriptions",
     *     tags={"Subscription Plans"},
     *     summary="Retrieve all subscriptions from Stripe",
     *     @OA\Response(
     *         response=200,
     *         description="All subscriptions retrieved successfully.",
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Internal server error.",
     *         @OA\JsonContent(
     *             @OA\Property(
     *                 property="message",
     *                 type="string",
     *                 example="An error occurred while retrieving subscriptions."
     *             )
     *         )
     *     )
     * )
     */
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
