<?php

// app/Http/Controllers/MarkerController.php

namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\Marker;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Validator;


class MarkerController extends BaseController
{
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

    // Retrieve all markers
    public function index()
    {
        $markers = Marker::with('user')->get();
        return $this->sendResponse($markers,'Marker retrieved successfully');
    }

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

    // Update a marker
    public function update(Request $request, Marker $marker)
    {
        $marker->update($request->all());
        return response()->json($marker, 200);
    }

    // Delete a marker
    public function destroy(Marker $marker)
    {
        $marker->delete();
        return response()->json(null, 204);
    }
}
