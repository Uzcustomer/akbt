<?php

namespace App\Imports;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Http;

class UsersExtraDataImport implements ToCollection, WithChunkReading, ShouldQueue
{

    public function startRow(): int
    {
        return 1;
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function chunkSize(): int
    {
        return 100;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        if($row[0]!='last_name'){

            $pasport_seria_raqam = $row[4].$row[5];
            $userProfileOne = UserProfile::where('passport_seria_number', '=', $pasport_seria_raqam)->first();

            if($userProfileOne && $row[11] != null){
                $imageContent = Http::get($row[11])->body();
                $extension = pathinfo(parse_url($row[11], PHP_URL_PATH), PATHINFO_EXTENSION);
                // Generate a unique file name
                $fileName = 'users/avatar/images/' . uniqid() . '.' . $extension;
                // Save the file to storage
                Storage::put('public/'.$fileName, $imageContent);

                $userProfile = UserProfile::find($userProfileOne->id);

                $userProfile->update([
                    'phone_number' => $row[10],
                    'image' => $fileName,
                ]);
            }
        }
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $k => $row) {
            $pasport_seria_raqam = $row[4].$row[5];
            $userProfileOne = UserProfile::where('passport_seria_number', '=', $pasport_seria_raqam)->first();

            if($userProfileOne){
                $imageContent = Http::get($row[11])->body();
                $extension = pathinfo(parse_url($row[11], PHP_URL_PATH), PATHINFO_EXTENSION);
                // Generate a unique file name
                $fileName = 'users/avatar/images/' . uniqid() . '.' . $extension;
                // Save the file to storage
                Storage::put('public/'.$fileName, $imageContent);

                $userProfile = UserProfile::find($userProfileOne->id);

                $userProfile->update([
                    'phone_number' => $row[10],
                    'image' => $fileName,
                ]);
            }
        }
    }

}
