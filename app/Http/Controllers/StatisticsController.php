<?php

namespace App\Http\Controllers;

use App\Exports\ExportSubjects;
use App\Exports\ExportSubjectsMonthly;
use App\Models\Book;
use App\Models\BookLanguage;
use App\Models\BooksType;
use App\Models\BookText;
use App\Models\Debtor;
use App\Models\Subject;
use App\Models\User;
use App\Models\Where;
use App\Models\Who;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class StatisticsController extends Controller
{
    function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin|Manager']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */

    public function statdebtors($language, Request $request)
    {
        // normalize inputs
        $from = trim($request->get('from')) ?: date('Y-m-d');
        $to = trim($request->get('to')) ?: date('Y-m-d');

        // use start/end of day for inclusive range and avoid DATE() on column
        $startDate = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
        $endDate = Carbon::createFromFormat('Y-m-d', $to)->endOfDay();

        $organization_id = $request->get('organization_id') ? (int)$request->get('organization_id') : null;

        // overall counts by status (GIVEN/TAKEN) — single, fast query
        $counts = DB::table('debtors')
            ->select('status', DB::raw('COUNT(*) as cnt'))
            ->when($organization_id, function ($q) use ($organization_id) {
                $q->where('organization_id', $organization_id);
            })
            ->whereBetween('taken_time', [$startDate, $endDate])
            ->groupBy('status')
            ->pluck('cnt', 'status'); // keyed by status

        // Paginated aggregation by reader: given and taken counts per reader
        $baseQuery = DB::table('debtors')
            ->select(
                'reader_id',
                DB::raw("SUM(CASE WHEN status = " . \App\Models\Debtor::$GIVEN . " THEN 1 ELSE 0 END) AS given"),
                DB::raw("SUM(CASE WHEN status = " . \App\Models\Debtor::$TAKEN . " THEN 1 ELSE 0 END) AS taken"),
                DB::raw('COUNT(*) AS total')
            )
            ->whereBetween('taken_time', [$startDate, $endDate])
            ->when($organization_id, function ($q) use ($organization_id) {
                $q->where('organization_id', $organization_id);
            })
            ->groupBy('reader_id')
            ->orderBy('total', 'desc'); // order by activity — adjust as needed

        // Use paginate on query builder (works for DB::table)
        $perPage = 20;
        $readerRows = $baseQuery->paginate($perPage, ['*'], 'page');

        // Load all user records (readers) for the current page and key by id
        $readerIds = collect($readerRows->items())->pluck('reader_id')->filter()->unique()->toArray();

        $readers = User::with('profile')
            ->whereIn('id', $readerIds)
            ->get()
            ->keyBy('id');

        // Optionally also preload any other needed related data here.

        // We don't need to send $statdebtors full collection to view (would be heavy),
        // but keep compatibility if you still want it:
        // $statdebtors = null; // not needed anymore

        return view('statistics.statdebtors', compact(
            'from', 'to', 'startDate', 'endDate',
            'counts', 'readerRows', 'readers', 'organization_id'
        ));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function employeestat($language, Request $request)
    {
        $from = $request->get('from') ?: date('Y-m-d');
        $to = $request->get('to') ?: date('Y-m-d');

        $startMonth = Carbon::createFromFormat('Y-m-d', $from)->startOfDay()->toDateTimeString();
        $endMonth = Carbon::createFromFormat('Y-m-d', $to)->endOfDay()->toDateTimeString();
        $userIds = DB::table('model_has_roles')
            ->where('model_type', 'App\Models\User') // Spatie package bo‘lsa
            ->whereIn('role_id', [1,2,3])
            ->pluck('model_id')
            ->toArray();
        $q = User::query();
        if (count($userIds)>0){
            $q->whereIn('id', $userIds);
        }
//        if (Auth::user()->hasRole('SuperAdmin')){
            $organization_id = Auth::user()->profile->organization_id;
            $q->with('profile')
                ->whereHas('profile', function (Builder $query) use ($organization_id) {
                    $query->where('organization_id', '=', $organization_id);
                });
//        }
        $usersStats =  $q->withCount([
                'booksCreated as bibliographicRecords_count' => function($q) use ($startMonth, $endMonth) {
                    $q->whereBetween('created_at', [$startMonth, $endMonth]);
                },
                'bookInformations as branchAttachments_count' => function($q) use ($startMonth, $endMonth) {
                    $q->whereBetween('created_at', [$startMonth, $endMonth]);
                },
                'bookInventars as copyCounts_count' => function($q) use ($startMonth, $endMonth) {
                    $q->whereBetween('created_at', [$startMonth, $endMonth]);
                },
                'debtorsGiven as issuedBooks_count' => function($q) use ($startMonth, $endMonth) {
                    $q->whereBetween('created_at', [$startMonth, $endMonth]);
                },
                'debtorsTaken as returnedBooks_count' => function($q) use ($startMonth, $endMonth) {
                    $q->whereBetween('created_at', [$startMonth, $endMonth]);
                },
                'createdProfiles as createdUsers_count' => function($q) use ($startMonth, $endMonth) {
                    $q->whereBetween('created_at', [$startMonth, $endMonth]);
                },
            ])
            ->paginate(10); // 15 ta user per page, xohlasa raqamni o‘zgartiring
        return view('statistics.employeestat', compact(
            'from', 'to', 'usersStats'
        ));
//        dd($usersStats);
//        $bibliographicRecords = DB::table('books')
//            ->select(DB::raw('created_by as user_id, COUNT(*) as total'))
//            ->whereBetween('created_at', [$startMonth, $endMonth])
//            ->groupBy('created_by')
//            ->pluck('total', 'user_id');
//        dd($bibliographicRecords);
//
//        $branchAttachments = DB::table('book_informations')
//            ->select(DB::raw('created_by as user_id, COUNT(*) as total'))
//            ->whereBetween('created_at', [$startMonth, $endMonth])
//            ->whereIn('created_by', $userIds)
//            ->groupBy('created_by')
//            ->pluck('total', 'user_id');
//
//        $copyCounts = DB::table('book_inventars')
//            ->select(DB::raw('created_by as user_id, COUNT(*) as total'))
//            ->whereBetween('created_at', [$startMonth, $endMonth])
//            ->whereIn('created_by', $userIds)
//            ->groupBy('created_by')
//            ->pluck('total', 'user_id');
//
//        $issuedBooks = DB::table('debtors')
//            ->select(DB::raw('created_by as user_id, COUNT(*) as total'))
//            ->where('status', \App\Models\Debtor::$GIVEN)
//            ->whereBetween('created_at', [$startMonth, $endMonth])
//            ->whereIn('created_by', $userIds)
//            ->groupBy('created_by')
//            ->pluck('total', 'user_id');
//
//        $returnedBooks = DB::table('debtors')
//            ->select(DB::raw('created_by as user_id, COUNT(*) as total'))
//            ->where('status', \App\Models\Debtor::$TAKEN)
//            ->whereBetween('created_at', [$startMonth, $endMonth])
//            ->whereIn('created_by', $userIds)
//            ->groupBy('created_by')
//            ->pluck('total', 'user_id');
//
//        $createdUsers = DB::table('user_profiles')
//            ->select(DB::raw('created_by as user_id, COUNT(*) as total'))
//            ->whereBetween('created_at', [$startMonth, $endMonth])
//            ->whereIn('created_by', $userIds)
//            ->groupBy('created_by')
//            ->pluck('total', 'user_id');
//
//        return view('statistics.employeestat', compact(
//            'from', 'to', 'startMonth', 'endMonth', 'usersEmps',
//            'bibliographicRecords', 'branchAttachments', 'copyCounts',
//            'issuedBooks', 'returnedBooks', 'createdUsers'
//        ));
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function debtorsshow($language, $reader_id, Request $request)
    {
        $from = trim($request->get('from')) ?: date('Y-m-d');
        $to = trim($request->get('to')) ?: date('Y-m-d');

        // use start/end day inclusive
        $startDate = Carbon::createFromFormat('Y-m-d', $from)->startOfDay();
        $endDate = Carbon::createFromFormat('Y-m-d', $to)->endOfDay();

        // Eager load reader and profile to avoid N+1
        $statdebtor_by_readers = Debtor::with(['reader', 'reader.profile'])
            ->where('reader_id', $reader_id)
            ->whereBetween('taken_time', [$startDate, $endDate])
            ->orderBy('taken_time', 'desc')
            ->paginate(10);

        $user = User::with('profile')->find($reader_id);

        return view('statistics.debtorsshow', compact('statdebtor_by_readers', 'from', 'to', 'user'));
    }

    public function statisticsByMonth($language, Request $request)
    {

        $month = $request->get('month');
        if ($month != null){
            var_dump($month);
        }
//        dd($request->all());
        //    $startDate = Carbon::createFromFormat('Y-m', $from)->startOfMonth();
        //    $endDate = Carbon::createFromFormat('Y-m', $to)->endOfMonth();
        // dd($from);
        //     $statbooks = Book::whereBetween('created_at', [$startDate, $endDate])->get();


        return view('statistics.statisticsByMonth', compact('month'));
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function statbooks($language, Request $request)
    // {
    //     // dd($request->get('from'));
    //     $from = (trim($request->get('from')))?trim($request->get('from')):date('Y-m');
    //     $to = (trim($request->get('to')))?trim($request->get('to')):date('Y-m');

    //     $startDate = Carbon::createFromFormat('Y-m', $from)->startOfMonth();
    //     $endDate = Carbon::createFromFormat('Y-m', $to)->endOfMonth();

    //     $statbooks = Book::whereBetween('created_at', [$startDate, $endDate])->get();

    //     dd($statbooks);
    //     $counts = $statbooks->countBy(function ($item) {
    //         return $item['books_type_id'];
    //     });
    //     // dd($counts);

    //     // dd($statbooks);
    //     $statdebtor_by_readers = Book::with(['bookInventar', 'BooksType', 'BooksType.translations', 'BookLanguage', 'BookLanguage.translations'])->whereBetween('created_at', [$startDate, $endDate])->distinct()->paginate(20,['books_type_id']);
    //     // dd($statdebtor_by_readers);
    //     return view('statistics.books.statbooks', compact('statbooks', 'from', 'to', 'counts', 'statdebtor_by_readers'));
    // }
    public function statbooks($language, Request $request)
    {

        $year = (trim($request->get('year'))) ? trim($request->get('year')) : date('Y');
        $years = range(2022, strftime("%Y", time()));

        $months = BooksType::getMonths();
        return view('statistics.books.statbooks', compact('year', 'months', 'years'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function booksshow($language, $reader_id, Request $request)
    {

        $from = (trim($request->get('from'))) ? trim($request->get('from')) : date('Y-m-d');
        $to = (trim($request->get('to'))) ? trim($request->get('to')) : date('Y-m-d');
        $statdebtor_by_readers = Debtor::with(['reader', 'reader.profile'])->where('reader_id', '=', $reader_id)->whereBetween(DB::raw('DATE(taken_time)'), [$from, $to])->paginate(10);
        $user = User::find($reader_id);


        return view('statistics.booksshow', compact('statdebtor_by_readers', 'from', 'to', 'user'));
    }

    public function statbooktypes($language, Request $request)
    {

        $year = (trim($request->get('year'))) ? trim($request->get('year')) : date('Y');
        $years = range(2022, strftime("%Y", time()));

        $booksTypes = BooksType::with('translations')->withCount(['books', 'journals'])->paginate(20);
        $months = BooksType::getMonths();

        return view('statistics.statbooktypes', compact('booksTypes', 'year', 'months', 'years'));
    }

    public function statbooktexts($language, Request $request)
    {

        $year = (trim($request->get('year'))) ? trim($request->get('year')) : date('Y');
        $years = range(2022, strftime("%Y", time()));

        $booksTypes = BookText::with('translations')->withCount(['books', 'journals'])->paginate(20);
        $months = BooksType::getMonths();

        return view('statistics.statbooktexts', compact('booksTypes', 'year', 'months', 'years'));
    }

    public function statbooksubjects($language, Request $request)
    {
        $year = $request->input('year', date('Y')); // Default to the current year
        $months = [
            1 => __('January'), 2 => __('February'), 3 => __('March'), 4 => __('April'),
            5 => __('May'), 6 => __('June'), 7 => __('July'), 8 => __('August'),
            9 => __('September'), 10 => __('October'), 11 => __('November'), 12 => __('December')
        ];

        $years = range(2022, strftime("%Y", time()));
        $keyword = trim($request->get('keyword'));

        $exportToExel = $request->get('excel');
        if ($exportToExel != null && $exportToExel == 1) {

            $file_name = 'subjects_' . date('Y_m_d_H_i_s') . '.xlsx';

            return Excel::download(new ExportSubjectsMonthly($year), $file_name);
        } else {
            $q = Subject::query();

            if ($keyword != null) {
                $q->whereHas('translations', function ($query) use ($keyword) {
                    if ($keyword) {
                        $query->where('title', 'like', '%' . $keyword . '%');
                    }
                });
            }
            $booksTypes = $q->with('translations')->withCount('books')->paginate(20);


            $subjectCounts = DB::table('books as b')
                ->leftJoin('book_inventars as bil', function ($join) {
                    $join->on('bil.book_id', '=', 'b.id');
                })
                ->where('b.status', 1)
                ->whereYear('bil.created_at', $year)
                ->groupBy('b.subject_id', DB::raw('MONTH(bil.created_at)'))
                ->select(
                    'b.subject_id',
                    DB::raw('MONTH(bil.created_at) as month'),
                    DB::raw('(SELECT COUNT(*) FROM books WHERE subject_id = b.subject_id AND status = 1) as book_count'),
                    DB::raw('COUNT(bil.id) as copy_count')
                )
                ->get()
                ->groupBy('subject_id');

            return view('statistics.statbooksubjects', compact('booksTypes', 'year', 'months', 'years', 'subjectCounts', 'keyword'));
        }


    }

    public function statbookwhos($language, Request $request)
    {
        $year = $request->get('year') ?: date('Y');
        $years = range(2022, now()->year);

        $booksTypes = Who::with('translations')->withCount(['books'])->paginate(20);
        $months = BooksType::getMonths();

        $countsInName = [];
        $countsInCopy = [];

        foreach ($booksTypes as $booksType) {
            foreach ($months as $k => $monthName) {
                $countsInName[$booksType->id][$k] = Who::GetCountBookByBookTypeByMonthAndId($booksType->id, $year, $k);
                $countsInCopy[$booksType->id][$k] = Who::GetCountBookCopiesByBookTypeByMonthAndId($booksType->id, $year, $k);
            }
        }
        return view('statistics.statbookwhos', compact(
            'booksTypes',
            'year',
            'months',
            'years',
            'countsInName',
            'countsInCopy'
        ));
    }


    public function statbookwhere($language, Request $request)
    {

        $year = (trim($request->get('year'))) ? trim($request->get('year')) : date('Y');
        $years = range(2022, strftime("%Y", time()));

        $booksTypes = Where::with('translations')->withCount(['books'])->paginate(20);
        $months = BooksType::getMonths();

        return view('statistics.statbookwhere', compact('booksTypes', 'year', 'months', 'years'));
    }

    public function statbooklangs($language, Request $request)
    {

        $year = (trim($request->get('year'))) ? trim($request->get('year')) : date('Y');
        $years = range(2022, strftime("%Y", time()));

        $bookLanguages = BookLanguage::with('translations')->withCount(['books'])->paginate(20);
        $months = BooksType::getMonths();

        return view('statistics.statbooklangs', compact('bookLanguages', 'year', 'months', 'years'));
    }


    public function statdebtorsbooktypes($language, Request $request)
    {
        $year = $request->get('year') ?? date('Y');
        $years = range(2022, date('Y'));

        $booksTypes = BooksType::with('translations')
            ->withCount(['books', 'journals'])
            ->paginate(20);

        $months = BooksType::getMonths();

        // to make access fast in Blade
        $countsInGiven = [];
        $countsInTaken = [];

        foreach ($booksTypes as $booksType) {
            foreach ($months as $k => $monthName) {
                $countsInGiven[$booksType->id][$k] = \App\Models\Debtor::GetCountBookByBookTypeByMonthAndIdAndStatus($booksType->id, $year, $k, \App\Models\Debtor::$GIVEN);
                $countsInTaken[$booksType->id][$k] = \App\Models\Debtor::GetCountBookByBookTypeByMonthAndIdAndStatus($booksType->id, $year, $k, \App\Models\Debtor::$TAKEN);
            }
        }

        return view('statistics.statdebtorsbooktypes',
            compact('booksTypes', 'year', 'months', 'years', 'countsInGiven', 'countsInTaken')
        );
    }

    public function statbookbytypes($language, Request $request)
    {
        $locale = app()->getLocale();
        $bookTypeIds = $request->get('books_type_id');

        $date_from = ($request->get('date_from')) ? $request->get('date_from') : date('Y-m-01');
        $date_to = ($request->get('date_to')) ? $request->get('date_to') : date('Y-m-d');

        $bookTypes = BooksType::getCache(function () {
            return BooksType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        if ($bookTypeIds != null && count($bookTypeIds) > 0) {

            $query = Debtor::selectRaw('
                books.books_type_id,
                DATE(debtors.created_at) as day,
                debtors.status,
                COUNT(*) as total
            ')
                ->join('books', 'books.id', '=', 'debtors.book_id')
                ->whereBetween('debtors.created_at', [
                    Carbon::parse($date_from)->startOfDay(),
                    Carbon::parse($date_to)->endOfDay(),
                ])
                ->whereIn('books.books_type_id', $bookTypeIds)
                ->groupBy('books.books_type_id', 'day', 'debtors.status')
                ->get();

            $results = $query->groupBy('books_type_id');

        }

        return view('statistics.statbookbytypes', compact('date_from', 'date_to', 'bookTypes', 'bookTypeIds'));
    }
//    public function statdebtorsbooktypes($language, Request $request)
//    {
//        $year  = $request->get('year') ?? date('Y');
//        $years = range(2022, date('Y'));
//
//        $booksTypes = BooksType::with('translations')
//            ->withCount(['books', 'journals'])
//            ->paginate(20);
//
//        $months = BooksType::getMonths();
//
//        // ✅ Fetch all counts in a SINGLE query
//        $rawCounts = Debtor::selectRaw('
//                    books.books_type_id,
//                    EXTRACT(MONTH FROM debtors.created_at) as month,
//                    debtors.status,
//                    COUNT(*) as total
//                ')
//            ->join('books', 'books.id', '=', 'debtors.book_id') // adjust if FK different
//            ->whereYear('debtors.created_at', $year)
//            ->whereIn('books.books_type_id', $booksTypes->pluck('id'))
//            ->groupBy('books.books_type_id', 'month', 'debtors.status')
//            ->get();
//
//
//        // ✅ Re-map them for Blade
//        $countsInGiven = [];
//        $countsInTaken = [];
//
//        foreach ($rawCounts as $row) {
//            $typeId = $row->books_type_id;
//            $month  = $row->month;
//            $status = $row->status;
//
//            if ($status == \App\Models\Debtor::$GIVEN) {
//                $countsInGiven[$typeId][$month] = $row->total;
//                echo $typeId;
//                echo "<br>";
//                echo $month;
//            } else {
//                $countsInTaken[$typeId][$month] = $row->total;
//            }
//        }
//        dd($countsInGiven);
//
//        return view('statistics.statdebtorsbooktypes',
//            compact('booksTypes', 'year', 'months', 'years', 'countsInGiven', 'countsInTaken')
//        );
//    }

}
