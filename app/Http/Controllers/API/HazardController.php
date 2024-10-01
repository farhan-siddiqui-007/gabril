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
     * @OA\Get(
     *     path="/api/hazards",
     *     summary="Retrieve a list of hazards",
     *     description="Get all hazards with localization support.",
     *     tags={"Hazards"},
     *     @OA\Response(
     *         response=200,
     *         description="Hazards retrieved successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Hazard retrieved successfully.")
     *         )
     *     )
     * )
     */
    public function index(Request $request)
    {
        $hazards = Hazard::get();
        $language = $request->header('Accept-Language');

 // Initialize an empty array to hold the processed hazards
        $hazardsArray = [];

        // Loop through each hazard and process it
        foreach ($hazards as $hazard) {
            $commit_message = $language === 'es' ? $hazard->name_sp : $hazard->name;
            $hazardsArray[] = [
                'id' => $hazard->id,
                'name' => $commit_message,
                'icon' => $hazard->icon,
                'created_at' => $hazard->created_at,
                'updated_at' => $hazard->updated_at,
            ];
        }

        return $this->sendResponse($hazardsArray, 'Hazard retrieved successfully.');
    }

    /**
     * @OA\Post(
     *     path="/api/hazards",
     *     summary="Create a new hazard",
     *     description="Store a newly created hazard.",
     *     tags={"Hazards"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "icon"},
     *             @OA\Property(property="name", type="string", description="Name of the hazard"),
     *             @OA\Property(property="icon", type="string", format="binary", description="Icon of the hazard (image file)")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Hazard saved successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Hazard Saved")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="errors", type="object",
     *                 @OA\Property(property="name", type="array",
     *                     @OA\Items(type="string", example="The name field is required.")
     *                 ),
     *                 @OA\Property(property="icon", type="array",
     *                     @OA\Items(type="string", example="The icon must be an image.")
     *                 )
     *             )
     *         )
     *     )
     * )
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

    /**
     * @OA\Post(
     *     path="/api/hazards/save",
     *     summary="Save marker hazards",
     *     description="Associate hazards with a specific marker.",
     *     tags={"Hazards"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"marker_id", "user_id", "hazards_id"},
     *             @OA\Property(property="marker_id", type="integer", description="ID of the marker"),
     *             @OA\Property(property="user_id", type="integer", description="ID of the user"),
     *             @OA\Property(property="hazards_id", type="string", description="Comma-separated list of hazard IDs")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Marker hazards saved successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object"),
     *             @OA\Property(property="message", type="string", example="Marker hazards Saved")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="errors", type="object",
     *                 @OA\Property(property="marker_id", type="array",
     *                     @OA\Items(type="string", example="The marker id field is required.")
     *                 ),
     *                 @OA\Property(property="user_id", type="array",
     *                     @OA\Items(type="string", example="The user id field is required.")
     *                 ),
     *                 @OA\Property(property="hazards_id", type="array",
     *                     @OA\Items(type="string", example="The hazards id field is required.")
     *                 )
     *             )
     *         )
     *     )
     * )
     */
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
     * @OA\Get(
     *     path="/api/hazards/{id}",
     *     summary="Retrieve a specific hazard",
     *     description="Get details of a specific hazard by ID.",
     *     tags={"Hazards"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the hazard",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Hazard retrieved successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Hazard retrieved successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Hazard not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Hazard not found.")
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
     *     path="/api/hazards/{id}",
     *     summary="Update a specific hazard",
     *     description="Update details of a specific hazard by ID.",
     *     tags={"Hazards"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the hazard",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name_sp"},
     *             @OA\Property(property="name_sp", type="string", description="Name of the hazard in Spanish")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Hazard updated successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data"),
     *             @OA\Property(property="message", type="string", example="Hazard Update successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Hazard not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Hazard not found.")
     *         )
     *     )
     * )
     */
    public function update(Request $request, $id)
    {
      //  dd($id);
       // Validate the request data
       $request->validate([
        //'name' => 'required|string',
        'name_sp' => 'required|string',
        //'icon' => 'nullable|string',
    ]);
//dd( $request->name_sp);
    // Find the hazard by ID
    $hazard = Hazard::findOrFail($id);

    // Update the hazard with new data
     $hazard->update([
     //   'name' => $request->name,
        'name_sp' => $request->name_sp,
    //    'icon' => $request->icon,
     ]);
     return $this->sendResponse($hazard, 'Hazard Update successfully.');

    }

    /**
     * @OA\Delete(
     *     path="/api/hazards/{id}",
     *     summary="Delete a specific hazard",
     *     description="Remove a specific hazard by ID.",
     *     tags={"Hazards"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID of the hazard",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Hazard deleted successfully.",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Hazard deleted successfully.")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Hazard not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Hazard not found.")
     *         )
     *     )
     * )
     */
    public function destroy($id)
    {
        //
    }
}
