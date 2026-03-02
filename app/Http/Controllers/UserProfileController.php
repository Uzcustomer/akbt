<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class UserProfileController
 * @package App\Http\Controllers
 */
class UserProfileController extends Controller
{
        /**
     * create a new instance of the class
     *
     * @return void
     */
    function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin|Manager|Accountant|Reader']);

        // $this->middleware('permission:list|create|edit|delete|user-list|user-create|user-edit|user-delete', ['only' => ['index', 'store']]);
        // $this->middleware('permission:create|user-create', ['only' => ['create', 'store']]);
        // $this->middleware('permission:edit|user-edit', ['only' => ['edit', 'update']]);
        // $this->middleware('permission:delete|user-delete', ['only' => ['destroy']]);
        // $this->middleware('permission:deletedb', ['only' => ['destroyDB']]);
        //  $this->middleware('permission:list|create|edit|delete', ['only' => ['index', 'store']]);
        //  $this->middleware('permission:create', ['only' => ['create', 'store']]);
        //  $this->middleware('permission:edit', ['only' => ['edit', 'update']]);
        //  $this->middleware('permission:delete', ['only' => ['destroy']]);
        //  $this->middleware('permission:deletedb', ['only' => ['destroyDB']]);

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index()
    {
        $perPage = 20;

        $userProfiles = UserProfile::whereNull('user_id')->orderBy('id', 'desc')->paginate($perPage);

        return view('user-profile.index', compact('userProfiles'))
            ->with('i', (request()->input('page', 1) - 1) * $userProfiles->perPage());
    }

    public function show($language, $id, Request $request){
        if ($id==1){
            $duplicatedInventarNumbers = User::select('inventar_number')
                ->groupBy('inventar_number')
                ->havingRaw('COUNT(*) > 1')
                ->pluck('inventar_number');

            $data = User::whereIn('inventar_number', $duplicatedInventarNumbers)
                ->whereDoesntHave('profile') // Users without related profile
                ->orderBy('inventar_number')
                ->paginate(20);


            return view('users.test', compact('data'));
        }
        if ($id==2){
            $duplicatedInventarNumbers = User::select('inventar_number')
                ->groupBy('inventar_number')
                ->havingRaw('COUNT(*) > 1')
                ->pluck('inventar_number');

            $data = User::whereIn('inventar_number', $duplicatedInventarNumbers)
                ->whereDoesntHave('profile') // Users without related profile
                ->orderBy('inventar_number')
                ->paginate(5);
//            foreach ($data as $v){
//                $users = User::where('inventar_number', '=', $v->inventar_number)->get();
//                foreach ($users as $user){
//                    if ($user->aboniment_id == null){
//                        $oldUser = User::find($user->id);
//                        if ($oldUser != null && $oldUser->profile == null){
//                            $oldUser->delete();
//                        }
//                    }
//                }
//            }

            return view('users.test', compact('data'));
        }




    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
        $userProfile = UserProfile::find($id);
        if ($userProfile != null && $userProfile->user_id == null) {

            if (!empty($userProfile->image) && \File::exists(public_path($userProfile->image))) {
                \File::delete(public_path($userProfile->image));
            }

            $userProfile->delete();

            $profiles = UserProfile::whereNull('user_id')->get();

            foreach ($profiles as $profile) {
                // Agar rasm mavjud bo‘lsa va fayl serverda bo‘lsa — o‘chir
                if($profile->user_id == null){
                    $profile->delete();
                    toast(__('HAMMASI UCHDI USERID nullar'), 'info');
                }
            }

            toast(__('Deleted successfully.'), 'info');
        }else{
            toast(__('ERROR USER ID EXISTS'), 'info');

        }

//        $userProfile->delete();

//        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('user-profiles.index', app()->getLocale());
    }

    public function userProfile($language)
    {
        $user = Auth::user();
        $userProfile = $user->profile;
        return view('user-profile.my', compact('userProfile', 'user'));

    }

}
