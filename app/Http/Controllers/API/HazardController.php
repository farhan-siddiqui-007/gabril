<?php
namespace App\Http\Controllers;
namespace App\Http\Controllers\API;
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use Validator;
use App\Models\Hazard;
use App\Models\MarkerHazard;

class HazardController extends BaseController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        dd("zXZXZXZX");
         // Fetch hazards from the database
         $hazards = DB::table('hazards')->get();

         // Translate the data
         $translatedHazards = $hazards->map(function ($hazard) {
             return [
                 'id' => $hazard->id,
                 'name' => __('hazards.name') . ': ' . $hazard->name,
                 'description' => __('hazards.description') . ': ' . $hazard->description,
             ];
         });



        return $this->sendResponse($translatedHazards, 'Hazard retrieved successfully.');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = $request->all();
        $validator = Validator::make($input,[
            'name' => 'required|string',
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image file
        ]);
        if($validator->fails()){
            return $this->sendError('Validation Error.', $validator->errors());
        }

        if ($request->hasFile('icon')) {
            $image = $request->file('icon');
            $imageName = time().'.'.$image->extension();
            $image->move(public_path('images'), $imageName);
            $input['icon'] = url('images/' . $imageName); // Save the path to the image
        }

        $hazard = Hazard::create($input);

        return $this->sendResponse($hazard,'Hazard Saved');
    }
    public function saveHazard(Request $request)
    {
        $input = $request->all();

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
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
