<?php
namespace App\Imports;

use App\Models\Marker;
use App\Models\Hazard;
use App\Models\Group;
use App\Models\TempData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
class MarkersImport implements ToCollection,WithHeadingRow, ShouldQueue,WithChunkReading,WithBatchInserts, WithValidation
{

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

	use Importable;
    protected $organizationId;

    public function __construct($organizationId)
    {
        $this->organizationId = $organizationId;

        \Log::info('Row 1 data:');
    }


	public function collection(Collection $rows)
	{
        foreach ($rows as $index => $row) {
		  // Dump the row data
          dd($row);

          // Alternatively, log the data
          \Log::info('Row data:', $row);
        $hazard_id        =  $row['marker_type'];
        $group_id_1       =  $row['group_id_1'];
        $group_id_2       =  $row['group_id_2'];
        $group_id_3       =  $row['group_id_3'];
        if ($hazard_id != null) {
            $hazard_id = Hazard::where('name', 'like', '%' . $hazard_id . '%')->where('organization_id',$this->organizationId)->select('id')->first();
        }
        if ($group_id_1 != 0 && $group_id_1 != "NONE") {
            $group_id_1 = Group::where('name', 'like', '%' . $group_id_1 . '%')->where('organization_id',$this->organizationId)->select('id')->first();
        }
        if ($group_id_2 != "NONE") {
            $group_id_2 = Group::where('name', 'like', '%' . $group_id_1 . '%')->where('organization_id',$this->organizationId)->select('id')->first();
        }
        if ($group_id_3 != "NONE") {
            $group_id_3 = Group::where('name', 'like', '%' . $group_id_1 . '%')->where('organization_id',$this->organizationId)->select('id')->first();
        }
		$marker = [
			'marker_title' => $row['marker_name'],
			'hazard_id' => $hazard_id ?? null,
			'internal_id' => $row['internal_id'],
			'color' => $row['email'],
			'longitude' => $row['longitude'],
			'latitude' => $row['latitude'],
			'proximity'=>  $row['proximity'],
			'description'=> $row['description'],
			'group_id_1'=> $group_id_1 ?? null,
			'group_id_2'=> $group_id_2 ?? null,
			'group_id_3'=> $group_id_3 ?? null,
			'extra'=> null,
		];
		return new TempData($marker);
    }
	}

	public function rules(): array
	{
		return [
			// 'id' => 'required',
			// 'first_name' => 'required',
			// 'last_name' => 'required',
			// 'contact_no' => 'required',
			// 'password' => 'required',
			// 'email' => 'required|unique:users,email',
			// 'username' => 'required|unique:users,username'
		];
	}

//	public function customValidationAttributes()
//	{
//		return [
//			'email.required' => 'email',
//		];
//	}

	public function chunkSize(): int
	{
		return 500;
	}

	public function batchSize(): int
	{
		return 1000;
	}
}
