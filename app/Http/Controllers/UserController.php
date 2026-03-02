<?php

namespace App\Http\Controllers;

use App\Exports\UsersExport;
use App\Models\BooksType;
use App\Models\Branch;
use App\Models\Department;
use App\Models\FormOfEducation;
use App\Models\Organization;
use App\Models\UserType;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Hash;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Cache;

// Boshida borligiga ishonch hosil qiling

class UserController extends Controller
{
    /**
     * create a new instance of the class
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin|Manager']);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index($language, Request $request)
    {

//        Excel::import(new UsersImport(), public_path('users.xlsx'));
//        Excel::import(new UsersExtraDataImport(), public_path('usersextra.xlsx'));


//         dispatch(new ProcessImportUsers());
//
//         Excel::import(new UsersImport, 'users.xlsx');

//        queueeee
//         Excel::queueImport(new UsersImport, 'users.xlsx');
//         Excel::queueImport(new UsersExtraDataImport(), 'usersextra.xlsx');

        $show_accardion = false;

        // $roles = Auth::user()
        //     ->getRoleNames()
        //     ->toArray();
        // if (in_array('SuperAdmin', $roles)) {
        //     $data = User::orderBy('id', 'desc')->paginate(20);
        // }
        // if (in_array('Manager', $roles)) {

        //     $data = User::with('profile')->orderBy('id', 'desc')->paginate(20);
        //     // dd($data);
        //     // dd(Auth::user()->profile);
        // }
        $is_rfid = $request->get('is_rfid');
        $is_active = $request->get('is_active');

        $from = trim($request->get('from'));
        $to = trim($request->get('to'));

        $page = trim($request->get('page'));
        $keyword = trim($request->get('keyword'));
        $inventar_number = trim($request->get('inventar_number'));
        $name = trim($request->get('name'));
        $email = trim($request->get('email'));
        $aboniment_id = trim($request->get('aboniment_id'));
        $role_id = trim($request->get('role_id'));
        $organization_id = trim($request->get('organization_id'));
        $branch_id = trim($request->get('branch_id'));
        $department_id = trim($request->get('department_id'));
        $faculty_id = trim($request->get('faculty_id'));
        $chair_id = $request->get('chair_id');
        $group_id = $request->get('group_id');
        $form_of_education_id = $request->get('form_of_education_id');
        $user_type_id = $request->get('user_type_id');
        $id = $request->get('id');
        $idTo = $request->get('id_to');

        $kursi = $request->get('kursi');

        $roles = Cache::remember('roles_all', 864000, function () {
            return Role::all();
        });

        $organizations = Organization::getCache(function () {
            return Organization::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });


        $formEducations = FormOfEducation::getCache(function () {
            return FormOfEducation::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        $kurslar = Cache::remember('user_profiless_kursi', 86400, function () {
            return DB::table('user_profiles')
                ->select('kursi')
                ->whereNotNull('kursi')
                ->groupBy('kursi')
                ->pluck('kursi')  // natija: ['1','2','3']
                ->mapWithKeys(function ($item) {
                    return [$item => $item]; // '1' => '1'
                })
                ->toArray();
        });


        $branches = Branch::getCache(function () {
            return Branch::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });


        $departments = Department::getCache(function () {
            return Department::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        $userTypes = UserType::getCache(function () {
            return UserType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        // $data = User::orderBy('id', 'desc')->paginate(20);
        $q = User::query();


        if (!empty($from) && !empty($to)) {
            // intval(substr('' . trim($request->get('from'))
            $q->orWhereBetween('inventar', [$from, $to]);
            // $q->orWhere(function($query) use ($from, $to){
            //     $query->whereBetween('id', [intval($from),intval($to)])
            //           ->orWhereBetween('id', [intval($from),intval($to)]);
            //   });
            $show_accardion = true;
        }

        if (!empty($from)) {
            $show_accardion = true;
            $q->orWhere('inventar', '=', $from);
        }
        if (!empty($to)) {
            $show_accardion = true;

            $q->orWhere('inventar', '=', $to);
        }
        if (!empty($id)) {
            $show_accardion = true;
            $q->orWhere('id', '=', $id);
        }

        if (!empty($idTo)) {
            $show_accardion = true;
            $q->orWhere('id', '=', $idTo);
        }
        if (!empty($id) && !empty($idTo)) {
            $show_accardion = true;
            $q->orWhere([
                ['id', '>=', (int)$id],
                ['id', '<=', (int)$idTo],
            ]);
//            $q->whereBetween('id', [(int)$id, (int)$idTo]);
        }
        if ($is_rfid != null && $is_rfid === 'on') {
            $q->whereNotNull('rfid_tag_id');
        }

        if ($is_active != null) {
            $q->where('status', '=', $is_active);
        } else {
            $is_active = 1;
        }

        if ($name != null) {
            $q->orWhere('name', 'LIKE', "%$name%");
        }
        if ($email != null) {
            $q->where('email', '=', $email);
        }
        if ($aboniment_id != null) {
            $q->orWhere('aboniment_id', '=', $aboniment_id);
        }
        if ($form_of_education_id != null) {
            $show_accardion = true;

            $q->orWhere('form_of_education_id', '=', $form_of_education_id);
        }
        if ($inventar_number != null) {
            $q->orWhere('inventar_number', '=', $inventar_number);
        }

        if (!empty($role_id)) {
            $model_roles = DB::table('model_has_roles')->select('model_id')->where('role_id', $role_id)->get();
            $user_id = [];
            foreach ($model_roles as $k => $v) {
                $user_id[$k] = $v->model_id;
            }
            $users = $q->whereIn('id', $user_id);
        }
        if ($keyword != null) {
            $show_accardion = true;
            $q->where('inventar_number', '=', $keyword)
                ->orWhere('email', '=', $keyword)
                ->orWhere('name', '=', $keyword);
        }
        if ($organization_id != null && $organization_id > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($organization_id) {
                    $query->where('organization_id', '=', $organization_id);
                });
        }else{
            $user = Auth::user()->profile;
            if ($user != null) {
                $organization_id = $user->organization_id;
//                $branch_id = $user->branch_id;
//                $department_id = $user->department_id;
                $q->with('profile')
                    ->whereHas('profile', function (Builder $query) use ($organization_id) {
                        $query->where('organization_id', '=', $organization_id);
                    });
            }
        }
        if ($kursi != null && $kursi > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($kursi) {
                    $query->where('kursi', '=', $kursi);
                });
        }

        if ($branch_id != null && $branch_id > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($branch_id) {
                    $query->where('branch_id', '=', $branch_id);
                });
        }

        if ($department_id != null && $department_id > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($department_id) {
                    $query->where('department_id', '=', $department_id);
                });
        }
        if ($faculty_id != null && $faculty_id > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($faculty_id) {
                    $query->where('faculty_id', '=', $faculty_id);
                });
        }
        if ($chair_id != null && $chair_id > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($chair_id) {
                    $query->where('chair_id', '=', $chair_id);
                });
        }
        if ($group_id != null && $group_id > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($group_id) {
                    $query->where('group_id', '=', $group_id);
                });
        }
        if ($user_type_id != null && $user_type_id > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($user_type_id) {
                    $query->where('user_type_id', '=', $user_type_id);
                });
        }
//        dd($kursi);
        $data = $q->with('roles')->orderBy('id', 'desc')->paginate(20);

        return view('users.index', compact('data', 'name', 'email', 'aboniment_id', 'roles', 'role_id', 'inventar_number', 'show_accardion', 'keyword', 'organizations', 'branches', 'departments', 'department_id', 'organization_id', 'branch_id', 'faculty_id', 'chair_id', 'group_id', 'page', 'from', 'to', 'request', 'id', 'form_of_education_id', 'formEducations', 'kurslar', 'kursi', 'idTo', 'is_rfid', 'is_active', 'user_type_id', 'userTypes'));
    }

    public function export($language, Request $request)
    {
        $file_name = 'user_' . date('Y_m_d_H_i_s') . '.xlsx';

        return Excel::download(new UsersExport($request), $file_name);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function printinventar($language, $id, Request $request)
    {
        $from = trim($request->get('from'));
        $to = trim($request->get('to'));
        if (!empty($from) && !empty($to)) {
            // intval(substr('' . trim($request->get('from'))
            $bookInventars = User::whereBetween('inventar_number', [intval($from), intval($to)])
                ->get();
            // $customPaper = array(0,0,720,1440);

            // $pdf = Pdf::loadView('pdf.inventarall', compact('bookInventars'));
            // return $pdf->download('invoices.pdf');
            return view('pdf.inventaruserall', compact('bookInventars'));
        } else {
            $user = User::find($id);
            if ($user->inventar_number != null) {
                return view('pdf.inventaroneuser', compact('user'));
            } else {
                toast(__('User does not has inventar number'), 'success');

                return redirect()->route('users.index', app()->getLocale())
                    ->with('success', 'User does not has inventar number');
            }
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
        $user = new User();
        $userRole = null;

        return view('users.create', compact('roles', 'user', 'userRole'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $this->validate(
            $request,
            [
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'inventar_number' => 'required|unique:users,inventar_number',
                'password' => 'required|confirmed',
                'roles' => 'required'
            ],
            [
                'name.required' => __('The :attribute field is required.'),
                'password.required' => __('The :attribute field is required.'),
                'email.required' => __('The :attribute field is required.'),
                'roles.required' => __('The :attribute field is required.'),
                'inventar_number.required' => __('The :attribute field is required.'),
                'inventar_number.unique' => __('The :attribute has already been taken.'),
                'password.confirmed' => __('The :attribute confirmation does not match.'),
                'email.unique' => __('The :attribute has already been taken.'),
            ],
            [
                'inventar_number' => __('Inventar Number'),
                'name' => __('Name'),
                'email' => __('Email'),
                'password' => __('Password'),
                'roles' => __('Role'),
            ]
        );

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
        $input['status'] = $input['status'];

        $user = User::create($input);
        $user->assignRole($request->input('roles'));

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse|\Illuminate\View\View
     */
    public function show($language, $id, Request $request)
    {
        $user = User::with('roles')->findOrFail($id);

        // Extract role names efficiently
//        $roleNames = $user->roles->pluck('name')->toArray();

        // Access control check
//        if (
//            (in_array('SuperAdmin', $roleNames) || in_array('Admin', $roleNames) || in_array('Manager', $roleNames))
//            && !Auth::user()->hasRole('SuperAdmin')
//        ) {
//            toast(__("You don't have access"), 'warning');
//
//            return redirect()
//                ->route('users.index', app()->getLocale())
//                ->with('error', __("You don't have access"));
//        }
        $year = (int) $request->get('year', date('Y'));
        if ($year < 2022) {
            $year = date('Y');
        }

        // Prepare data for view
        $months = BooksType::getMonths();
        $years = range(2022, (int) date('Y'));

        return view('users.show', compact('user', 'year', 'years', 'months'));
    }

    public function showcard($language, $id, Request $request)
    {
        $user = User::find($id);

//        $parts = explode(' ', $user->name);
//        dd($parts);
//        // $parts = ["BAXTIYOROVA", "NOZIMAXON", "BEKTURDI", "QIZI"]
//
//        $familya = $parts[0] ?? '';
//        $ismi = $parts[1] ?? '';
//        $otasining_ismi = implode(' ', array_slice($parts, 2)); // "BEKTURDI QIZI"

//        return view('pdf.shor-user-card', compact('user'));

        $pdf = Pdf::loadView('pdf.shor-user-card', compact('user'))
            ->setPaper([0, 0, 255, 382], 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setPaper('a4'); // you can set label size too

        return $pdf->download('labels.pdf'); // or ->stream() for browser

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function cardtemplate($language, Request $request)
    {
        $id = trim($request->get('userid'));
        $user = User::with(['profile.organization', 'profile.faculty'])->findOrFail($id);

        return view('pdf.usercardprinter', array('user' => $user));

//        $pdf = Pdf::loadView('pdf.usercardprinter', compact('user')); // you can set label size too
//        $pdf->setPaper([0, 0, 85.6, 53.98], 'landscape'); // mm ishlatadigan versiya
//        $pdf = Pdf::loadView('pdf.usercardprinter', compact('user'))
//            ->setPaper([0, 0, 255, 382], 'portrait')
//            ->setOption('isHtml5ParserEnabled', true)
//            ->setPaper('a4'); // you can set label size too
//
//        return $pdf->download($user->id.'-id-card-labels.pdf'); // or ->stream() for browser


    }
    public function card($language, Request $request)
    {
        $id = trim($request->get('userid'));

        $from = trim($request->get('from'));
        $to = trim($request->get('to'));

        $page = trim($request->get('page'));
        $keyword = trim($request->get('keyword'));
        $inventar_number = trim($request->get('inventar_number'));
        $name = trim($request->get('name'));
        $email = trim($request->get('email'));
        $role_id = trim($request->get('role_id'));
        $organization_id = trim($request->get('organization_id'));
        $branch_id = trim($request->get('branch_id'));
        $department_id = trim($request->get('department_id'));
        $faculty_id = trim($request->get('faculty_id'));
        $chair_id = trim($request->get('chair_id'));
        $group_id = trim($request->get('group_id'));
        $user_type_id = $request->get('user_type_id');


        $q = User::query();

        if (!empty($id)) {
            $q->orWhere('id', '=', $id);
            $user = $q->first();
            if ($user != null ) {
                return view('pdf.usercard', array('user' => $user));
            }
        }
        if (!empty($from) && !empty($to)) {
            // intval(substr('' . trim($request->get('from'))
            $q->orWhereBetween('inventar', [$from, $to]);
            // $q->orWhere(function($query) use ($from, $to){
            //     $query->whereBetween('id', [intval($from),intval($to)])
            //           ->orWhereBetween('id', [intval($from),intval($to)]);
            //   });
        }

        if (!empty($from)) {
            $q->orWhere('inventar', '=', $from);
        }
        if (!empty($to)) {
            $q->orWhere('inventar', '=', $to);
        }

        if ($name != null) {
            $q->orWhere('name', 'LIKE', "%$name%");
        }
        if ($email != null) {
            $q->orWhere('email', 'LIKE', "%$email%");
        }
        if ($inventar_number != null) {
            $q->orWhere('inventar_number', 'LIKE', "%$inventar_number%");
        }

        if (!empty($role_id)) {
            $model_roles = DB::table('model_has_roles')->select('model_id')->where('role_id', $role_id)->get();
            $user_id = [];
            foreach ($model_roles as $k => $v) {
                $user_id[$k] = $v->model_id;
            }
            $users = $q->whereIn('id', $user_id);
        }
        if ($keyword != null) {
            $q->where('inventar_number', 'LIKE', "%$keyword%")
                ->orWhere('email', 'LIKE', "%$keyword%")
                ->orWhere('name', 'LIKE', "%$keyword%");
        }
        if ($organization_id != null && $organization_id > 0) {
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($organization_id) {
                    $query->where('organization_id', '=', $organization_id);
                });
        }else{
            $user = Auth::user()->profile;
            if ($user != null) {
                $organization_id = $user->organization_id;
                $branch_id = $user->branch_id;
                $department_id = $user->department_id;
                $q->with('profile')
                    ->whereHas('profile', function (Builder $query) use ($organization_id) {
                        $query->where('organization_id', '=', $organization_id);
                    });
            }
        }

        if ($branch_id != null && $branch_id > 0) {
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($branch_id) {
                    $query->where('branch_id', '=', $branch_id);
                });
        }

        if ($department_id != null && $department_id > 0) {
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($department_id) {
                    $query->where('department_id', '=', $department_id);
                });
        }
        if ($faculty_id != null && $faculty_id > 0) {
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($faculty_id) {
                    $query->where('faculty_id', '=', $faculty_id);
                });
        }
        if ($chair_id != null && $chair_id > 0) {
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($chair_id) {
                    $query->where('chair_id', '=', $chair_id);
                });
        }
        if ($group_id != null && $group_id > 0) {
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($group_id) {
                    $query->where('group_id', '=', $group_id);
                });
        }
        if ($user_type_id != null && $user_type_id > 0) {
            $show_accardion = true;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($user_type_id) {
                    $query->where('user_type_id', '=', $user_type_id);
                });
        }
        $users = $q->orderBy('id', 'desc')->paginate(20);

        return view('pdf.cards', array('users' => $users));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function edit($language, $id)
    {
        $user = User::find($id);
//        $role = $user->getRoleNames()->toArray();
//        if ((in_array('SuperAdmin', $role) || in_array('Admin', $role) || in_array('Manager', $role)) && !Auth::user()->hasRole('SuperAdmin')) {
//            toast(__("You don't have access"), 'warning');
//            return back(302)->with('error', 'Something went wrong!');
//        } else {
//        }
        $roles = Role::pluck('name', 'name')->all();

        $userRole = $user->roles->pluck('name', 'name')->all();
        return view('users.edit', compact('user', 'roles', 'userRole'));
    }

    public function rfidshow($language, $rfid_tag_id, Request $request)
    {
        $q = User::query();


        if ($rfid_tag_id != "") {
            $q->where('rfid_tag_id', '=', $rfid_tag_id);
        }
        $user = $q->first();

        return view('users.rfidshow', compact('user', 'rfid_tag_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, User $user)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'confirmed',
            'roles' => 'required'
        ]);

        $input = $request->all();

        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            $input = Arr::except($input, array('password'));
        }
        $input['status'] = $input['status'];

        $user = User::find($user->id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id', $user->id)->delete();
        $user->assignRole($request->input('roles'));
        toast(__('User updated successfully.'), 'success');

        return redirect()->route('users.index', app()->getLocale())
            ->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($language, $id)
    {
        $user = User::find($id);
        $user->status = 0;
        $user->save();
        toast(__('User deleted successfully.'), 'success');

        return redirect()->route('users.index', app()->getLocale())
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function delete($language, $id, Request $request)
    {
        $type = $request->input('type');

        // BooksType::find($id)->delete();
        $user = User::find($id);
        if ($type == 'DELETE') {
            User::find($id)->delete();
            UserProfile::where('user_id', '=', $id)->delete();
            // $booksType->isActive=false;
            // $booksType->Save();
            toast(__('Deleted successfully.'), 'info');
            return back();
        } else {
            return view('users.show', compact('user'));
        }
    }


    public function removerfid($language, $id, Request $request)
    {
        $user = User::find($id);

        if ($user != null) {
            $user->rfid_tag_id = null;
            $user->save();
            toast(__('Successfully saved'), 'info');
            return back();

        } else {
            toast(__('Item not found!'), 'danger');
            return back();

        }

    }

}
