<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use Validator;

use App\Models\MarkerNote;
/**
 * @OA\Tag(
 *     name="MarkerNotes",
 *     description="Marker note management"
 * )
 */
class MarkerNoteController extends BaseController
{

    /**
     * @OA\Get(
     *     path="/marker-notes",
     *     tags={"MarkerNotes"},
     *     summary="Retrieve all marker notes",
     *     @OA\Response(
     *         response=200,
     *         description="Marker notes retrieved successfully",
     *     )
     * )
     */
    public function index()
    {
        //
    }


    /**
     * @OA\Post(
     *     path="/marker-notes",
     *     tags={"MarkerNotes"},
     *     summary="Create a new marker note",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"marker_id", "user_id", "note"},
     *             @OA\Property(property="marker_id", type="integer", example=1),
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="note", type="string", example="This is a note.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Marker note created successfully",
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
            'note' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);

        $markerTodo = MarkerNote::create([
            'user_id' =>$input['user_id'],
            'note' => $input['note'],
            'marker_id'=> $input['marker_id']
        ]);

        return $this->sendResponse($markerTodo,'Marker  Note Saved');
    }

    /**
     * @OA\Get(
     *     path="/marker-notes/{id}",
     *     tags={"MarkerNotes"},
     *     summary="Retrieve a specific marker note",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker note",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker note retrieved successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker note not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker note not found.")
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
     *     path="/marker-notes/{id}",
     *     tags={"MarkerNotes"},
     *     summary="Update a specific marker note",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker note",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="note", type="string", example="Updated note content.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker note updated successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker note not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker note not found.")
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
     *     path="/marker-notes/{id}",
     *     tags={"MarkerNotes"},
     *     summary="Delete a specific marker note",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker note",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker note deleted successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker note not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker note not found.")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        //
    }
}
