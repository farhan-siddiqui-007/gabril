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
    }

    /**
     * Process the rows from the Excel file.
     *
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            if ($this->isRowEmpty($row)) {
                continue;
            }
            // Validate and retrieve hazard and group IDs
            $hazardId = $this->getHazardId($row['marker_type']);
            $groupId1 = $this->getGroupId($row['1st_group']);
            $groupId2 = $this->getGroupId($row['2nd_group']);
            $groupId3 = $this->getGroupId($row['3rd_group']);

            // Prepare marker data
            $markerData = [
                'organization_id'=> $this->organizationId,
                'marker_title' => $row['marker_name'],
                'hazard_id' =>$hazardId,
                'hazard_name' => $row['marker_type'],
                'internal_id' => $row['internal_id'],
                'color' => $row['color'],
                'longitude' => $row['longitude'],
                'latitude' => $row['latitude'],
                'proximity' => $row['proximity'],
                'description' => $row['description'],
                'group_name_1' => $row['1st_group'],
                'group_name_2' => $row['2nd_group'],
                'group_name_3' => $row['3rd_group'],
                'group_id_1' => $groupId1,
                'group_id_2' => $groupId2,
                'group_id_3' => $groupId3,
                'status' => 0,
                'extra' => null,
            ];
            if ($hazardId != null && $groupId1 != null && $groupId2 != null && $groupId3!= null) {
                $markerData['status']= 1;
            }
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
            $value = str_replace(['_', '-'], ' ', strtolower($hazardName)); // Convert input to lowercase
            $hazard = Hazard::whereRaw('LOWER(name) LIKE ?', ['%' . $value . '%']) // Use LOWER for database comparison
                ->select('id')->first();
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
            if (strtoupper($groupName) === "ALL") {
                return '0';
            }
            $group = Group::whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($groupName) . '%']) // Convert input to lowercase
                ->where('organization_id', $this->organizationId)
                ->select('id')
                ->first();
            return $group ? $group->id : null;
        }
        return "NONE";
    }

    protected function isRowEmpty($row)
    {
        // Columns to check for emptiness
    // $columnsToCheck = ['marker_type', '1st_group', '2nd_group', '3rd_group'];
    $columnsToCheck = ['marker_name','marker_type','internal_id','color','longitude','latitude','proximity','description','1st_group','2nd_group','3rd_group',];
    return empty(array_filter($columnsToCheck, function ($key) use ($row) {
        return isset($row[$key]) && !is_null($row[$key]) && $row[$key] !== '';
    }));
        // return empty(array_filter($row->toArray(), function ($value) {
        //     return !is_null($value) && $value !== '';
        // }));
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
