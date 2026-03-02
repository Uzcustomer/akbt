<?php

namespace App\Http\Controllers;

use App\Charts\LibraryDeptorStatsChart;
use App\Charts\SampleChart;
use App\Exports\ExportDebtors;
use App\Models\Branch;
use App\Models\Chair;
use App\Models\Debtor;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Organization;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Class DebtorController
 * @package App\Http\Controllers
 */
class DebtorController extends Controller
{
    /**
     * create a new instance of the class
     *
     * @return void
     */
    function __construct()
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
        $today = Carbon::today()->toDateString();

        $q = Debtor::query();
        $perPage = 10;
        $from = $request->get('from') ?: null;
        $to = $request->get('to') ?: date('Y-m-d');

        $status = trim($request->get('status'));
        $keyword = trim($request->get('keyword'));
        $barcode = trim($request->get('barcode'));
        $title = trim($request->get('title'));
        $organization_id = trim($request->get('organization_id'));
        $branch_id = trim($request->get('branch_id'));
        $faculty_id = trim($request->get('faculty_id'));
        $department_id = trim($request->get('department_id'));
        $chair_id = trim($request->get('chair_id'));

        $organizations = Organization::active()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');
        $branchs = Branch::active()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');
        $faculties = Faculty::active()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');
        $chairs = Chair::active()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');

        $departments = Cache::remember('departments_active_' . app()->getLocale(), 86400, function () {
            return Department::active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        // date convert
        $startMonth = null;
        if ($from !== null) {
            $startMonth = Carbon::createFromFormat('Y-m-d', $from)
                ->startOfDay()
                ->toDateTimeString();
        }

        $endMonth = Carbon::createFromFormat('Y-m-d', $to)
            ->endOfDay()
            ->toDateTimeString();
        if($status != null && $status != 'all' && $status != 3){
            $q->where('status', $status);
        }else{
            if ($status == 3){
                $q->where('status', Debtor::$GIVEN);
                $q->whereRaw("DATEDIFF(return_time, ?) < 0", [$today]);
            }else{
                $status='all';
            }
        }

        if ($keyword) {
            $q->whereHas('reader', fn($query) =>
                $query->where('inventar_number', $keyword)
            );
        }

        if ($faculty_id) {
            $q->whereHas('reader.profile', function ($query) use ($faculty_id) {
                $query->where('faculty_id', $faculty_id);
            });
        }


        if ($department_id) {
            $q->whereHas('reader.profile', fn($query) =>
                $query->where('department_id', $department_id)
            );
        }

        if ($barcode) {
            $q->whereHas('bookInventar', fn($query) =>
            $query->where('bar_code', $barcode)
            );
        }

        if ($title) {
            $q->whereHas('book', function ($query) use ($title) {
                $query->where(function ($sub) use ($title) {
                    $sub->where('dc_title', $title)
                        ->orWhere('location_index', $title)
                        ->orWhere('dc_UDK', $title)
                        ->orWhere('dc_BBK', $title)
                        ->orWhere('ISBN', $title)
                        ->orWhere('extra1', $title);
                });
            });
        }
// created_at filter
        if ($startMonth !== null) {
            $q->whereBetween('created_at', [$startMonth, $endMonth]);
        }

        $debtors = $q->select('reader_id')
            ->selectRaw("
        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as given_count,
        SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as taken_count,
        COUNT(*) as total_count
    ")
            ->groupBy('reader_id')
            ->with(['reader:id,name,email,inventar_number'])
            ->paginate($perPage);

        $totalAllQuery = Debtor::query()
            ->when($faculty_id || $department_id, function ($q) use ($faculty_id, $department_id) {
                $q->whereHas('reader.profile', function ($sub) use ($faculty_id, $department_id) {
                    if (!empty($faculty_id)) {
                        $sub->where('faculty_id', $faculty_id);
                    }
                    if (!empty($department_id)) {
                        $sub->where('department_id', $department_id);
                    }
                });
            })
            ->when($status, function ($q) use ($status) {
                if($status != null && $status != 'all' && $status != 3){
                    $q->where('status', $status);
                }
            })
            ->when($startMonth && $endMonth, function ($q) use ($startMonth, $endMonth) {
                $q->whereBetween('created_at', [$startMonth, $endMonth]);
            })
            ->selectRaw("
        SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as total_given,
        SUM(CASE WHEN status = 2 THEN 1 ELSE 0 END) as total_taken,
        SUM(CASE WHEN status = 0 THEN 1 ELSE 0 END) as total_deleted,
        SUM(CASE WHEN status = 1 AND DATEDIFF(return_time, '$today') < 0 THEN 1 ELSE 0 END) as total_overdue,
        COUNT(*) as total_all
    ")
            ->first();

        $totalAll = $totalAllQuery ? $totalAllQuery->toArray() : [
            'total_given' => 0,
            'total_taken' => 0,
            'total_deleted' => 0,
            'total_all' => 0,
            'total_overdue' => 0,
        ];
//        $totalAll = null;
        $chart = new LibraryDeptorStatsChart($totalAll);


         return view('debtor.index', compact('debtors', 'chart', 'status', 'keyword', 'barcode', 'title', 'organizations', 'organization_id', 'branchs', 'branch_id', 'faculties', 'faculty_id', 'departments', 'department_id', 'totalAll', 'from', 'to'));
    }


    public function export($language, Request $request)
    {
        $file_name = 'books-debtors_' . date('Y_m_d_H_i_s') . '.xlsx';
        $keyword = trim($request->get('keyword'));
        $status = trim($request->get('status'));
        $barcode = trim($request->get('barcode'));
        $title = trim($request->get('title'));
        $department_id = trim($request->get('department_id'));
        $faculty_id = trim($request->get('faculty_id'));
        $from = $request->get('from') ?: null;
        $to = $request->get('to') ?: date('Y-m-d');

        // date convert
        $startMonth = null;
        if ($from !== null) {
            $startMonth = Carbon::createFromFormat('Y-m-d', $from)
                ->startOfDay()
                ->toDateTimeString();
        }
         $endMonth = Carbon::createFromFormat('Y-m-d', $to)
            ->endOfDay()
            ->toDateTimeString();


        return Excel::download(new ExportDebtors($keyword, $status, $barcode, $title, $department_id,  $faculty_id, $startMonth, $endMonth), $file_name);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $debtor = new Debtor();
        return view('debtor.create', compact('debtor'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Debtor::rules());

        $debtor = Debtor::create(Debtor::GetData($request));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('debtors.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($language, $id, Request $request)
    {
        $status = trim($request->get('status'));
        $perPage = 10;
        $user = User::find($id);
        $q = Debtor::query();

        if($status != null && $status != 'all'){
            $q->where('status', $status);
        }

        $q->where('reader_id', $id);

        $debtors = $q->orderBy('status', 'asc')->paginate($perPage);

        return view('debtor.show', compact('debtors', 'user'))->with('i', (request()->input('page', 1) - 1) * $debtors->perPage());
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($language, $id)
    {
        $debtor = Debtor::find($id);

        return view('debtor.edit', compact('debtor'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Debtor $debtor
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, Debtor $debtor)
    {

        request()->validate(Debtor::rules());

        $debtor->update(Debtor::GetData($request));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('debtors.index', app()->getLocale());
    }

    // /**
    //  * @param int $id
    //  * @return \Illuminate\Http\RedirectResponse
    //  * @throws \Exception
    //  */
    // public function destroy($language, $id)
    // {
    //     $debtor = Debtor::find($id)->delete();
    //     toast(__('Deleted successfully.'), 'info');

    //     return redirect()->route('debtors.index', app()->getLocale());
    // }
}
