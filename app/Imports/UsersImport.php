<?php

namespace App\Imports;

use App\Models\Faculty;
use App\Models\FormOfEducation;
use App\Models\Group;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class UsersImport implements ToCollection, WithChunkReading, ShouldQueue
{
    // /**
    // * @param array $row
    // *
    // * @return \Illuminate\Database\Eloquent\Model|null
    // */
//     public function model(array $row)
//     {
//         if($row[0] != 'Talaba ID'){
//             dd($row);
//         }
//         $oldUSer = User::where('login', '=', $row[0])->first();
//         if ($oldUSer == null) {
//             $data = [
//                 'login' => $row[0],
//                 'name' => $row[1],
//                 'email' => $row[0] . '@gmail.com',
//                 'password' => Hash::make($row[2]),
//                 'inventar_number' => 'f' . (User::count() + 1),
//                 'status' => 1,
//             ];
//             $user = User::create($data);
//             $user->assignRole([5]);
//             $gender_id = 0;
//             if ($row[9] == "Erkak") {
//                 $gender_id = 1;
//             } else {
//                 $gender_id = 2;
//             }
//             $userProfileData = [
//                 'phone_number' =>  $row[0],
//                 'pnf_code' =>  $row[3],
//                 'passport_seria_number' =>  $row[2],
//                 'date_of_birth' =>  $row[10],
//                 'kursi' =>  $row[11],
//                 'address' =>  $row[5].', '.$row[6],
//                 'gender_id' =>  $gender_id,
//                 'organization_id' =>  1,
//                 'branch_id' =>  1,
//                 'department_id' =>  1,
//                 'user_id' =>  $user->id,
//             ];
//             return  UserProfile::create($userProfileData);
//         }
//         // return new User([
//         //     'name'     => $row[0],
//         //     'email'    => $row[1],
//         //     'password' => Hash::make($row[2]),
//         //  ]);
//     }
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

//    public function collection(Collection $rows)
//    {
//        $usersData = [];
//        $profilesData = [];
//
//        foreach ($rows as $k => $row) {
//            if ($k >= 1) {
//                $gender_id = $row[7] === "Erkak" ? 1 : 2;
//                $faculty_id = Faculty::createOrUpdateByTitle($row[13])->id;
//                $group_id = Group::createOrUpdateByTitle($row[14], 'uz', $faculty_id)->id;
//                $form_of_education_id = FormOfEducation::createOrUpdateByTitle($row[21])->id;
//
//                // 🔹 User uchun tayyorlab qo‘yamiz
//                $usersData[] = [
//                    'login' => $row[0],
//                    'name' => $row[1],
//                    'student_id_number' => $row[0],
//                    'email' => $row[0] . '@gmail.com',
//                    'password' => Hash::make('Akbttsul2025'),
//                    'inventar_number' => $row[0],
//                    'status' => 1,
//                    'form_of_education_id' => $form_of_education_id,
//                    'updated_at' => now(),
//                    'created_at' => now(),
//                ];
//
//                // 🔹 Profile uchun tayyorlab qo‘yamiz
//                $profilesData[] = [
//                    'login' => $row[0], // user_id topish uchun vaqtincha loginni saqlab qo‘yamiz
//                    'phone_number' => $row[0],
//                    'pnf_code' => $row[10],
//                    'passport_seria_number' => $row[9],
//                    'date_of_birth' => strval($row[8]),
//                    'kursi' => $row[12],
//                    'gender_id' => $gender_id,
//                    'user_type_id' => 1,
//                    'faculty_id' => $faculty_id,
//                    'group_id' => $group_id,
//                    'organization_id' => 1,
//                    'branch_id' => 1,
//                    'department_id' => 1,
//                    'updated_at' => now(),
//                    'created_at' => now(),
//                ];
//            }
//        }
//
//        // 🔹 Users uchun upsert (login unique bo‘lishi kerak!)
//        User::upsert(
//            $usersData,
//            ['login'], // unique ustun
//            ['name', 'student_id_number', 'email', 'password', 'inventar_number', 'status', 'updated_at', 'form_of_education_id']
//        );
//
//        // 🔹 User id larni olish
//        $users = User::whereIn('login', collect($usersData)->pluck('login'))->get(['id', 'login']);
//
//        $profilesFinal = [];
//        foreach ($profilesData as $profile) {
//            $userId = $users->firstWhere('login', $profile['login'])->id;
//
//            // 🔹 login ni olib tashlab, user_id ni qo‘shamiz
//            unset($profile['login']);
//
//            $profilesFinal[] = array_merge(
//                $profile,
//                ['user_id' => $userId]
//            );
//        }
//
//        // 🔹 UserProfiles uchun upsert
//        UserProfile::upsert(
//            $profilesFinal,
//            ['user_id'], // unique
//            [
//                'phone_number',
//                'pnf_code',
//                'passport_seria_number',
//                'date_of_birth',
//                'kursi',
//                'gender_id',
//                'user_type_id',
//                'faculty_id',
//                'group_id',
//                'organization_id',
//                'branch_id',
//                'department_id',
//                'updated_at'
//            ]
//        );
//    }

//
    public function collection(Collection $rows)
    {
        foreach ($rows as $k => $row) {
            // if($k>=1500 && $k<1900){
            if ($k >= 1) {
                $gender_id = $row[7] === "Erkak" ? 1 : 2;
                $faculty_id = Faculty::createOrUpdateByTitle($row[13])->id;

                $group_id = Group::createOrUpdateByTitle($row[14], 'uz', $faculty_id)->id;

                // foydalanuvchini login orqali topamiz yoki yangisini yaratamiz
                $user = User::updateOrCreate(
                    ['login' => $row[0]], // qidiriladigan ustunlar
                    [ // yangilanishi kerak bo'lgan maydonlar
                        'name' => $row[1],
                        'student_id_number' => $row[0],
                        'email' => $row[0] .$row[0] . '@gmail.com',
                        'password' => Hash::make('Akbttsul2025'),
                        'inventar_number' => $row[0],
                        'status' => 1,
                    ]
                );

                $user->assignRole([5]);

                // endi UserProfile update or create
                UserProfile::updateOrCreate(
                    ['user_id' => $user->id], // bog‘lanish sharti
                    [
                        'phone_number' => $row[0],
                        'pnf_code' => $row[10],
                        'passport_seria_number' => $row[9],
                        'date_of_birth' => strval($row[8]),
                        'kursi' => $row[12],
                        'address' =>  $row[5].', '.$row[6],
                        'gender_id' => $gender_id,
                        'user_type_id' => 1,
                        'faculty_id' => $faculty_id,
                        'group_id' => $group_id,
                        'organization_id' => 1,
                        'branch_id' => 1,
                        'department_id' => 1,
                    ]
                );
            }
        }
    }
}
