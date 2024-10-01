<?php

// app/Http/Controllers/MarkerController.php
// make annotation in controller
namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\Marker;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Validator;
use App\Models\Hazard;
use App\Models\MarkerHazard;
use App\Models\User;
use App\Models\MarkerComment;
use App\Models\MarkerTodo;
use App\Models\MarkerNote;
use App\Models\MarkerLink;


  /**
 * @OA\Tag(
 *     name="Markers",
 *     description="Marker management"
 * )
 */

class MarkerController extends BaseController
{

 /**
     * @OA\Post(
     *     path="/markers",
     *     tags={"Markers"},
     *     summary="Create a new marker",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"user_id", "lat", "long", "color"},
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="lat", type="number", example=34.0522),
     *             @OA\Property(property="long", type="number", example=-118.2437),
     *             @OA\Property(property="color", type="string", example="red"),
     *             @OA\Property(property="icon", type="string", format="binary")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Marker created successfully",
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
    // Create a new marker
    public function store(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input, [
            'user_id'   => 'required|exists:users,id', // Ensure user_id exists in the users table
            'lat'       => 'required|numeric',
            'long'      => 'required|numeric',
       //     'flag_lat'  => 'required|boolean',
       //     'flag_long' => 'required|boolean',
            'color'     => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
        if ($request->hasFile('icon')) {
            $image = $request->file('icon');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);

            // Generate the full URL
            $imageUrl = url('images/' . $imageName);
            $input['icon'] = $imageUrl;
        }
        $marker = Marker::create($input);
       // $marker = Marker::create($request->all());
    return $this->sendResponse($marker,'Marker Saved');
       // return response()->json($marker, 201);
    }
 /**
     * @OA\Get(
     *     path="/markers",
     *     tags={"Markers"},
     *     summary="Retrieve all markers",
     *     @OA\Parameter(
     *         name="lat",
     *         in="query",
     *         required=false,
     *         description="Latitude to filter markers",
     *         @OA\Schema(type="number")
     *     ),
     *     @OA\Parameter(
     *         name="long",
     *         in="query",
     *         required=false,
     *         description="Longitude to filter markers",
     *         @OA\Schema(type="number")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Markers retrieved successfully",
     *
     *     )
     * )
     */
    // Retrieve all markers
    public function index(Request $request)
    {    $latitude=isset($request->lat) ? $request->lat:'';

        $longitude=isset($request->long) ? $request->long:'';;
        if( $latitude!="" && $longitude!="" ){
            $radius = 1; // Radius in miles

            $markers = Marker::select('*')
            ->selectRaw("(
                3959 * acos(
                    cos(radians(?)) * cos(radians(lat)) * cos(radians(long) - radians(?)) +
                    sin(radians(?)) * sin(radians(lat))
                )
            ) AS distance", [$latitude, $longitude, $latitude])
            ->having('distance', '<=', $radius)
            ->with(['user', 'hazards' => function($query) {
                $query->with('hazards'); // Eager load related hazard details
            }])
            ->get();
    }else{

        $markers = Marker::with(['user', 'hazards' => function($query) {
            $query->with('hazards'); // Eager load related hazard details
        }])->get();
    }
        return $this->sendResponse($markers,'Marker retrieved successfully');

    }

    /**
     * @OA\Get(
     *     path="/markers/{id}",
     *     tags={"Markers"},
     *     summary="Retrieve a specific marker",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker retrieved successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker not found.")
     *         )
     *     )
     * )
     */
    // Retrieve a specific marker
    public function show($id)
    {
        $marker = Marker::where('user_id',$id)->get();
        // $marker = Marker::create($request->all());


        if (is_null($marker)) {
            return $this->sendError('Marker not found.');
        }

        return $this->sendResponse($marker, 'Marker retrieved successfully.');

    }
 /**
     * @OA\Put(
     *     path="/markers/{id}",
     *     tags={"Markers"},
     *     summary="Update a specific marker",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="lat", type="number", example=34.0522),
     *             @OA\Property(property="long", type="number", example=-118.2437),
     *             @OA\Property(property="color", type="string", example="blue")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker updated successfully",
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker not found.")
     *         )
     *     )
     * )
     */
    // Update a marker
    public function update(Request $request, Marker $marker)
    {
        $marker->update($request->all());
        return response()->json($marker, 200);
    }

    /**
     * @OA\Delete(
     *     path="/markers/{id}",
     *     tags={"Markers"},
     *     summary="Delete a specific marker",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the marker",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Marker delete successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Marker not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Marker not found.")
     *         )
     *     )
     * )
     */
    // Delete a marker
    public function destroy(Marker $marker)
    {
        $marker->delete();
        return $this->sendResponse("", 'Marker delete successfully.');
    }

    /**
     * @OA\Post(
     *     path="/markers/option",
     *     tags={"Markers"},
     *     summary="Save options for marker (hazards, comments, todo, notes, links)",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"option", "user_id", "marker_id"},
     *             @OA\Property(property="option", type="integer", example=1),
     *             @OA\Property(property="user_id", type="integer", example=1),
     *             @OA\Property(property="marker_id", type="integer", example=1),
     *             @OA\Property(property="hazards_id", type="string", example="1,2,3"),
     *             @OA\Property(property="comment", type="string", example="This is a comment."),
     *             @OA\Property(property="name", type="string", example="Todo item"),
     *             @OA\Property(property="note", type="string", example="This is a note."),
     *             @OA\Property(property="link", type="string", example="http://example.com"),
     *             @OA\Property(property="description", type="string", example="Link description")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Option saved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Marker hazards Saved")
     *         )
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
    public function saveoption(Request $request)
    {
        $input = $request->all();
        if($input['option']==1)//hazards
        {
        $validator = Validator::make($input,[
            'marker_id' => 'required|integer',
            'user_id' => 'required|integer',
            'hazards_id' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);
      // Explode hazards_id string into an array
      $hazardIds = explode(',', $input['hazards_id']);

    // Create a new Hazard for each hazard_id
    foreach ($hazardIds as $hazardId) {
        $markerTodo = MarkerHazard::create([
            'user_id' =>$input['user_id'],
            'hazards_id' =>$hazardId,
            'marker_id'=> $input['marker_id']
        ]);
    }

        return $this->sendResponse($markerTodo,'Marker  hazards Saved');
    }
    if($input['option']==2)//comments
    {

        $validator = Validator::make($input,[
            'user_id' => 'required|exists:users,id',
            'marker_id' => 'required|integer',
            'comment' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $markerId= $input['marker_id'];
        $marker = Marker::findOrFail($markerId);

        $comment = $marker->comments()->create([
            'user_id' =>$input['user_id'],
            'comment' => $input['comment'],
            'marker_id'=>$markerId
        ]);

        return $this->sendResponse($comment,'Marker  Comment Saved');

    }

    if($input['option']==3)//Todo
    {
        $validator = Validator::make($input,[
            'marker_id' => 'required|integer',
            'user_id' => 'required|integer',
            'name' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);
       $hazardIds = explode(',', $input['name']);

       // Create a new Hazard for each hazard_id
       foreach ($hazardIds as $hazardId) {
        $markerTodo = MarkerTodo::create([
            'user_id' =>$input['user_id'],
            'name' => $hazardId,
            'marker_id'=> $input['marker_id']
        ]);
    }

        return $this->sendResponse($markerTodo,'Marker  Todo Saved');

    }

    if($input['option']==4)//Notes
    {
        $validator = Validator::make($input,[
            'marker_id' => 'required|integer',
            'user_id' => 'required|integer',
            'note' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);

        $MarkerNote = MarkerNote::create([
            'user_id' =>$input['user_id'],
            'note' => $input['note'],
            'marker_id'=> $input['marker_id']
        ]);

        return $this->sendResponse($MarkerNote,'Marker  Note Saved');
    }

    if($input['option']==5)//Links
    {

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

    }
    public function updateoption(Request $request)
    {
        $input = $request->all();
        if($input['option']==1)//hazards
        {
        $validator = Validator::make($input,[
            'marker_id' => 'required|integer',
            'user_id' => 'required|integer',
            'hazards_id' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);
      // Explode hazards_id string into an array
      $hazardIds = explode(',', $input['hazards_id']);

    // Create a new Hazard for each hazard_id
    foreach ($hazardIds as $hazardId) {
        $markerTodo = MarkerHazard::create([
            'user_id' =>$input['user_id'],
            'hazards_id' =>$hazardId,
            'marker_id'=> $input['marker_id']
        ]);
    }

        return $this->sendResponse($markerTodo,'Marker  hazards Saved');
    }
    if($input['option']==2)//comments
    {

        $validator = Validator::make($input,[
            //'user_id' => 'required|exists:users,id',
            'id' => 'required|integer',
            'comment' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $markerId= $input['marker_id'];
        $marker = Marker::findOrFail($markerId);
        $comment = MarkerComment::where('id', $input['id'])
                   ->where('user_id',$input['user_id'])
                   ->where('marker_id',$markerId)
                  ->update([
                'comment' => $input['comment']
            ]);

        // $comment = $marker->comments()->create([
        //     'user_id' =>$input['user_id'],
        //     'comment' => $input['comment'],
        //     'marker_id'=>$markerId
        // ]);

        return $this->sendResponse($comment,'Marker  Comment Saved');

    }

    if($input['option']==3)//Todo
    {
        $validator = Validator::make($input,[
           // 'marker_id' => 'required|integer',
            'id' => 'required|integer',
            'name' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);
     //  $hazardIds = explode(',', $input['name']);

       // Create a new Hazard for each hazard_id
       //foreach ($hazardIds as $hazardId) {
        $markerTodo = MarkerTodo::where('id',$input['id'])
            ->where('user_id',$input['user_id'])
            ->where('marker_id',$input['marker_id'])
           ->update([
            'name'=> $input['name']
        ]);
   // }

        return $this->sendResponse('','Marker  Todo updated');

    }

    if($input['option']==4)//Notes
    {
        $validator = Validator::make($input,[
           // 'marker_id' => 'required|integer',
            'id' => 'required|integer',
            'note' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);

         $MarkerNote = MarkerNote::where('id',$input['id'])
         ->where('user_id',$input['user_id'])
         ->where('marker_id',$input['marker_id'])
            ->update([

            'note'=> $input['note']
        ]);

        return $this->sendResponse($MarkerNote,'Marker  Note Updated');
    }

    if($input['option']==5)//Links
    {

        $validator = Validator::make($input,[
            'updated_id' => 'required|integer',
           // 'user_id' => 'required|integer',
           // 'link' => 'required|string',
           // 'description' => 'required|string',
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }
       // $marker = Marker::findOrFail($markerId);

        $markerTodo = MarkerLink::where('id',$input['updated_id'])->update([
            // 'user_id' =>$input['user_id'],
             'link' => $input['link'],
            'description' => $input['description'],
           // 'marker_id'=> $input['marker_id']
        ]);

        return $this->sendResponse($markerTodo,'Marker  Link Saved');
    }

    }
    public function getalloption(Request $request)
    {
        $input = $request->all();
       // $limit=$input['limit'];
       // $offset=$input['offset'];
        if($input['option']==1)//hazards
        {
            //add where with user_id if in request with isset parameter


            $markers = MarkerHazard::with('hazards','marker');
            if (isset($input['user_id'])) {
                $markers = $markers->where('user_id', $input['user_id']);
            }
            if (isset($input['marker_id'])) {
                $markers = $markers->where('marker_id', $input['marker_id']);
            }

            // $markers =$markers->limit($limit)
            // ->offset($offset)
            $markers =$markers->get();
            return $this->sendResponse($markers,'MarkerHazard retrieved successfully');

        }
        if($input['option']==2)//comments
        {
            $markers = MarkerComment::with('user','marker');
            if (isset($input['user_id'])) {
                $markers = $markers->where('user_id', $input['user_id']);
            }
            if (isset($input['marker_id'])) {
                $markers = $markers->where('marker_id', $input['marker_id']);
            }
            $markers =$markers->get();
            return $this->sendResponse($markers,'MarkerComment retrieved successfully');
        }
        if($input['option']==3)//Todo
        {
            $markers = MarkerTodo::with('user');
            if (isset($input['user_id'])) {
                $markers = $markers->where('user_id', $input['user_id']);
            }
            if (isset($input['marker_id'])) {
                $markers = $markers->where('marker_id', $input['marker_id']);
            }
            $markers =$markers->get();
            return $this->sendResponse($markers,'MarkerTodo retrieved successfully');
        }
        if($input['option']==4)//Notes
        {
            $markers = MarkerNote::with('user');
            if (isset($input['user_id'])) {
                $markers = $markers->where('user_id', $input['user_id']);
            }
            if (isset($input['marker_id'])) {
                $markers = $markers->where('marker_id', $input['marker_id']);
            }
            $markers =$markers->get();
            return $this->sendResponse($markers,'MarkerNote retrieved successfully');
        }
        if($input['option']==5)//Links
        {
            $markers = MarkerLink::with('user');
            if (isset($input['user_id'])) {
                $markers = $markers->where('user_id', $input['user_id']);
            }
            if (isset($input['marker_id'])) {
                $markers = $markers->where('marker_id', $input['marker_id']);
            }
            $markers =$markers->get();
            return $this->sendResponse($markers,'MarkerLink retrieved successfully');
        }
    }

}
