<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use Validator;
use App\Models\User;
use App\Models\MarkerTodo;


/**
 * @OA\Tag(
 *     name="MarkerTodos",
 *     description="Marker todo management"
 * )
 */
class MarkerTodoController extends BaseController
{
    /**
     * @OA\Get(
     *     path="/marker-todos",
     *     tags={"MarkerTodos"},
     *     summary="Retrieve all marker todos",
     *     @OA\Response(
     *         response=200,
     *         description="Marker todos retrieved successfully",
     *     )
     * )
     */
    public function index()
    {
        //
    }
 /**
     * @OA\Post(
     *     path="/marker-todos",
     *     tags={"MarkerTodos"},
     *     summary="Create a new marker todo",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"marker_id", "user_id", "name"},
     *             @OA\Property(property="marker_id", type="integer", example=1),
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Buy groceries"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Marker todo created successfully",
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
            'name' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);

        $markerTodo = MarkerTodo::create([
            'user_id' =>$input['user_id'],
            'name' => $input['name'],
            'marker_id'=> $input['marker_id']
        ]);

        return $this->sendResponse($markerTodo,'Marker  Todo Saved');
    }

    /**
     * @OA\Get(
     *     path="/marker-todos/{id}",
     *     tags={"MarkerTodos"},
     *     summary="Retrieve a specific marker todo",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker todo",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker todo retrieved successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker todo not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker todo not found.")
     *         )
     *     )
     * )
     */
    public function show($id)
    {
        //
    }

    /**
     * @OA\Put(
     *     path="/marker-todos/{id}",
     *     tags={"MarkerTodos"},
     *     summary="Update a specific marker todo",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker todo",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string", example="Updated todo name")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker todo updated successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker todo not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker todo not found.")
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
     *     path="/marker-todos/{id}",
     *     tags={"MarkerTodos"},
     *     summary="Delete a specific marker todo",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker todo",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker todo deleted successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker todo not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker todo not found.")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        //
    }
}
