<?php
namespace App\Http\Controllers;
namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use Validator;

use App\Models\MarkerLink;
/**
 * @OA\Tag(
 *     name="MarkerLinks",
 *     description="Marker link management"
 * )
 */
class MarkerLinkController extends BaseController
{
       /**
     * @OA\Get(
     *     path="/marker-links",
     *     tags={"MarkerLinks"},
     *     summary="Retrieve all marker links",
     *     @OA\Response(
     *         response=200,
     *         description="Marker links retrieved successfully",
     *
     *     )
     * )
     */
    public function index()
    {
        //
    }

    /**
     * @OA\Post(
     *     path="/marker-links",
     *     tags={"MarkerLinks"},
     *     summary="Create a new marker link",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"marker_id", "user_id", "link", "description"},
     *             @OA\Property(property="marker_id", type="integer", example=1),
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="link", type="string", example="http://example.com"),
     *             @OA\Property(property="description", type="string", example="This is a link description.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Marker link created successfully",
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Validation Error",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Validation Error."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function store(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input,[
            'marker_id' => 'required|integer',
            'user_id' => 'required|integer',
            'link' => 'required|string',
            'description' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);

        $markerTodo = MarkerLink::create([
            'user_id' =>$input['user_id'],
            'link' => $input['link'],
            'description' => $input['description'],
            'marker_id'=> $input['marker_id']
        ]);

        return $this->sendResponse($markerTodo,'Marker  Link Saved');
    }

    /**
     * @OA\Get(
     *     path="/marker-links/{id}",
     *     tags={"MarkerLinks"},
     *     summary="Retrieve a specific marker link",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker link",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker link retrieved successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker link not found",
     *
     *     )
     * )
     */
    public function show($id)
    {
        //
    }

    /**
     * @OA\Put(
     *     path="/marker-links/{id}",
     *     tags={"MarkerLinks"},
     *     summary="Update a specific marker link",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker link",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="link", type="string", example="http://updated-example.com"),
     *             @OA\Property(property="description", type="string", example="Updated link description.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker link updated successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker link not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker link not found.")
     *         )
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * @OA\Delete(
     *     path="/marker-links/{id}",
     *     tags={"MarkerLinks"},
     *     summary="Delete a specific marker link",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker link",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker link deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Marker link deleted successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker link not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker link not found.")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        //
    }
}
