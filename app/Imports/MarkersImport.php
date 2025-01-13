<?php

namespace App\Imports;

use App\Models\Marker;
use App\Models\Hazard;
use App\Models\Group;
use App\Models\TempData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class MarkersImport implements ToCollection,WithHeadingRow,
//  ShouldQueue, WithChunkReading, WithBatchInserts,
WithValidation
{
    use Importable;

    protected $organizationId;

    /**
     * Constructor to initialize the organization ID.
     *
     * @param int $organizationId
     */
    public function __construct($organizationId)
    {
        $this->organizationId = $organizationId;
        // \Log::info("Processing Row");
    }

    /**
     * Process the rows from the Excel file.
     *
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
         // Debugging: Log the rows instead of dd()
    // \Log::info("Rows Data:", $rows->toArray()); // This will log the data for inspection

        foreach ($rows as $index => $row) {
            // \Log::info("Processing Row {$index}", $row->toArray());

            // Validate and retrieve hazard and group IDs
            $hazardId = $this->getHazardId($row['marker_type']);
            $groupId1 = $this->getGroupId($row['1st_group']);
            $groupId2 = $this->getGroupId($row['2nd_group']);
            $groupId3 = $this->getGroupId($row['3rd_group']);

            // Prepare marker data
            $markerData = [
                'marker_title' => $row['marker_name'],
                'marker_title' => $row['marker_name'],
                'hazard_id' => $hazardId,
                'internal_id' => $row['internal_id'],
                'color' => $row['color'], // Adjust column name if needed
                'longitude' => $row['longitude'],
                'latitude' => $row['latitude'],
                'proximity' => $row['proximity'],
                'description' => $row['description'],
                'group_id_1' => $groupId1,
                'group_id_2' => $groupId2,
                'group_id_3' => $groupId3,
                'extra' => $this->organizationId,
            ];
            // Save marker to the TempData table
            TempData::create($markerData);
        }
    }

    /**
     * Retrieve the hazard ID based on the name.
     *
     * @param string|null $hazardName
     * @return int|null
     */
    protected function getHazardId($hazardName)
    {
        if ($hazardName) {
            $hazard = Hazard::where('name', 'like', '%' . $hazardName . '%')
                // ->where('organization_id', $this->organizationId)
                ->select('id')
                ->first();
                return $hazard ? $hazard->id : null; // Use a standard null check

        }

        return null;
    }

    /**
     * Retrieve the group ID based on the name.
     *
     * @param string|null $groupName
     * @return int|null
     */
    protected function getGroupId($groupName)
    {
        if ($groupName && strtoupper($groupName) !== "NONE") {
            $group = Group::where('name', 'like', '%' . $groupName . '%')
                ->where('organization_id', $this->organizationId)
                ->select('id')
                ->first();

                return $group ? $group->id : null;
        }

        return null;
    }

    /**
     * Define the validation rules for the rows.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            // 'marker_name' => 'nullable|string',
            // 'internal_id' => 'nullable|string',
            // 'color' => 'nullable|string',
            // 'longitude' => 'required',
            // 'latitude' => 'required',
            // 'proximity' => 'nullable',
            // 'description' => 'nullable|string',
            // 'marker_type' => 'nullable|string',
            // 'group_id_1' => 'nullable|string',
            // 'group_id_2' => 'nullable|string',
            // 'group_id_3' => 'nullable|string',
        ];
    }

}
