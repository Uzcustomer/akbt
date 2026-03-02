<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\BookFileType;
use App\Models\BookInventar;
use App\Models\BookLanguage;
use App\Models\BooksType;
use App\Models\BookTakenWithoutPermission;
use App\Models\BookText;
use App\Models\BookTextType;
use App\Models\Branch;
use App\Models\Debtor;
use App\Models\Department;
use App\Models\InventoryDetail;
use App\Models\InventorySession;
use App\Models\Organization;
use App\Models\Subject;
use App\Models\User;
use App\Models\Where;
use App\Models\Who;
use App\Services\BookInventarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ApiController extends Controller
{
    protected $bookInventarService;

    public function __construct(BookInventarService $bookInventarService)
    {
        $this->bookInventarService = $bookInventarService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function books(Request $request)
    {

        $q = Book::query();

        $book_bookType_id = trim($request->get('book_type_id'));
        $book_bookLanguage_id = trim($request->get('book_language_id'));
        $book_bookText_id = trim($request->get('book_text_id'));
        $book_bookTextType_id = trim($request->get('book_text_type_id'));
        $book_access_type_id = trim($request->get('book_access_type_id'));
        $book_file_type_id = trim($request->get('book_file_type_id'));
        $book_subject_id = trim($request->get('book_subject_id'));
        $book_author_id = trim($request->get('book_author_id'));
        $status = trim($request->get('status'));
        $keyword = trim($request->get('keyword'));
        $book_subject_id = trim($request->get('book_subject_id'));
        $id = trim($request->get('id'));
        $isbn = trim($request->get('isbn'));
        $title = trim($request->get('title'));
        $location_index = trim($request->get('location_index'));

        $per_page = trim($request->get('per_page')) ?: 20;


        if ($book_bookType_id != null && $book_bookType_id > 0) {
            $q->where('books_type_id', '=', $book_bookType_id);
        }

        if ($book_bookLanguage_id != null && $book_bookLanguage_id > 0) {
            $q->where('book_language_id', '=', $book_bookLanguage_id);
        }
        if ($book_bookText_id != null && $book_bookText_id > 0) {
            $q->where('book_text_id', '=', $book_bookText_id);
        }
        if ($book_bookTextType_id != null && $book_bookTextType_id > 0) {
            $q->where('book_text_type_id', '=', $book_bookTextType_id);
        }
        if ($book_access_type_id != null && $book_access_type_id > 0) {
            $q->where('book_access_type_id', '=', $book_access_type_id);
        }
        if ($book_file_type_id != null && $book_file_type_id > 0) {
            $q->where('book_file_type_id', '=', $book_file_type_id);
        }

        // if ($book_subject_id != null && $book_subject_id>0)
        // {
        //     $show_accardion=true;
        //     $q->where('subject_id', '=', $book_subject_id);
        // }

        if ($book_subject_id != null && $book_subject_id > 0) {

            $dc_subjects = \App\Models\BookSubject::GetTitleById($book_subject_id);
            $q->whereJsonContains('dc_subjects', $dc_subjects);
        }

        if ($book_author_id != null && $book_author_id > 0) {
            $author = \App\Models\Author::GetTitleById($book_author_id);
            $q->whereJsonContains('dc_authors', $author);
        }
        if ($status != null) {
            if ($status > 2) {
                if ($status == 3) {
                    $q->where('full_text_path', '<>', "");
                }
                if ($status == 4) {
                    $q->where('dc_source', '<>', "");
                }

            } else {
                $q->where('status', '=', $status);
            }
        } else {
            $status = 1;
        }
        if ($keyword != null) {
            $q->where(function ($query) use ($keyword) {
                $query->orWhere('dc_authors', 'LIKE', '%' . $keyword . '%');
            })
                ->orWhere('dc_title', 'LIKE', "%$keyword%")
                ->orWhere('dc_UDK', 'LIKE', "%$keyword%")
                ->orWhere('ISBN', 'LIKE', "%$keyword%")
                ->orWhere('published_year', 'LIKE', "%$keyword%")->orWhereHas('extraAuthorBooks', function ($query) use ($keyword) {
                    if ($keyword) {
                        $query->where('name', 'like', '%' . $keyword . '%');
                    }
                });
        }

        if ($id != null && $id > 0) {
            $q->where('id', '=', $id);
        }
        if ($isbn != null && $isbn > 0) {
            $q->where('ISBN', 'LIKE', "%$isbn%");
        }
        if ($title != "") {
            $q->where('dc_title', 'LIKE', "%$title%");
        }
        if ($location_index != "") {
            $q->where('location_index', 'LIKE', "%$location_index%");
        }

        $stores = $q->with(['BooksType', 'BooksType.translations', 'BookLanguage', 'BookLanguage.translations'])->orderBy('id', 'desc')->paginate($per_page);
        // $stores = Book::active()->paginate(20);

        return response()->json($stores, 200);
    }

    public function booksshow($id)
    {

        $book = Book::with(['bookInventar', 'BooksType', 'BooksType.translations', 'BookLanguage', 'BookLanguage.translations'])->find($id);
        return response()->json($book, 200);
    }
    /**
     * Get BookInventar by RFID
     */
//    public function booksrfid(string $rfid_tag_id)
//    {
//        // Step 1: Find ID from Redis map
////        $id = Cache::store('redis')->hget('rfid_map', $rfid_tag_id);
//        $id = Redis::hget('rfid_map', $rfid_tag_id);
//        if (!$id) {
//            $id = BookInventar::where('rfid_tag_id', $rfid_tag_id)->value('id');
//            if (!$id) {
//                return response()->json(null, 200);
//            }
//            Redis::hset('rfid_map', $rfid_tag_id, $id);
//        }
//
//        // 3) Cache full details per ID (normal Cache is fine here)
//        return Cache::store('redis')->remember(
//            "book_inventar:{$id}",
//            86400, // 1 day
//            fn () => BookInventar::with([
//                'book',
//                'debtor',
//            ])->find($id)
//        );
//    }


    public function booksrfidgate($rfid_tag_id)
    {

        if (empty($rfid_tag_id)) {
            return response()->json(['error' => 'RFID not provided'], 400);
        }

        $bookInventar = $this->bookInventarService->getBookInventarByRfid($rfid_tag_id);

        if ($bookInventar == null) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json([
            'id' => $bookInventar['id'],
            'rfid_tag_id' => $bookInventar['rfid_tag_id'],
            'isActive' => $bookInventar['isActive'],
        ], 200);
    }

    public function booksrfid($rfid_tag_id)
    {
        if (empty($rfid_tag_id)) {
            return response()->json(null, 404);
        }
        $bookInventar = BookInventar::with(['book', 'activeDebtors.reader'])
            ->where('rfid_tag_id', $rfid_tag_id)
            ->first();
        $bookInventar = BookInventar::with([
            'book',
            // nested eager load with selected columns for reader (must include readers.id)
            'activeDebtors'
        ])
            ->where('rfid_tag_id', $rfid_tag_id)
            ->first();
        if (!$bookInventar) {
            return response()->json(null, 404);
        }

        return response()->json($bookInventar, $bookInventar ? 200 : 404);
    }


    public function bookInventarByRfid($id)
    {

        if ($id == 'E28068940000501A4F65C5AA') {
            return response()->json(true, 200);
        } else {
            return response()->json(false, 404);
        }
    }

    public function geInventarByRfidCode($id)
    {
        $inventor = BookInventar::where('rfid_tag_id', $id)->first();
        if ($inventor) {
            $bookBibliographics = Book::GetBibliographicById($inventor->book_id);
            return response()->json($bookBibliographics, 200);
        } else {
            return response()->json(false, 404);
        }
//        if($id=='E28068940000501A4F65C5AA'){
//            return response()->json(true, 200);
//        }else{
//            return response()->json(false, 404);
//        }
//        $bookInventar = BookInventar::find($id);
//        return response()->json($bookInventar, 200);
    }


    public function bookTypes()
    {
        $stores = BooksType::active()->paginate(20);

        return response()->json($stores, 200);
    }

    public function bookLanguages()
    {
        $stores = Cache::remember('book_languages',  now()->addSeconds(86400), function () {
            return BookLanguage::active()->paginate(20);
        });

        return response()->json($stores, 200);
    }

    public function bookTexts()
    {
        $stores = Cache::remember('book_texts',  now()->addSeconds(86400), function () {
            return BookText::active()->paginate(20);
        });

        return response()->json($stores, 200);
    }

    public function bookTextType()
    {
        $stores = Cache::remember('book_text_types',  now()->addSeconds(86400), function () {
            return BookTextType::active()->paginate(20);
        });
        return response()->json($stores, 200);
    }

    public function bookFileTypes()
    {
        $stores = Cache::remember('book_file_types',  now()->addSeconds(86400), function () {
            return BookFileType::active()->paginate(20);
        });
        return response()->json($stores, 200);
    }

    public function subjects()
    {
        $stores = Cache::remember('subjects',  now()->addSeconds(86400), function () {
            return Subject::active()->paginate(20);
        });
        return response()->json($stores, 200);
    }

    public function organizations()
    {
        $organizations = Cache::remember('organizations_' . app()->getLocale(),  now()->addSeconds(86400), function () {
            return Organization::active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        return response()->json($organizations, 200);
    }

    public function branches()
    {
        $branch = Cache::remember('branches_' . app()->getLocale(),  now()->addSeconds(86400), function () {
            return Branch::active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        return response()->json($branch, 200);
    }

    public function departments()
    {
        $departments = Cache::remember('departments_main_' . app()->getLocale(),  now()->addSeconds(86400), function () {
            return Department::active()
                ->where('organization_id', '=', 1)
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        return response()->json($departments, 200);
    }

    public function whos()
    {
        $stores = Cache::remember('whos',  now()->addSeconds(86400), function () {
            return Who::active()->paginate(20);
        });
        return response()->json($stores, 200);
    }

    public function wheres()
    {
        $stores = Cache::remember('wheres',  now()->addSeconds(86400), function () {
            return Where::active()->paginate(20);
        });
        return response()->json($stores, 200);
    }

    public function inventars(Request $request)
    {
        $from = trim($request->get('from'));
        $to = trim($request->get('to'));
        $inventar = trim($request->get('inventar'));
        $perPage = 20;
        $q = BookInventar::query();

        if (!empty($from) && !empty($to)) {
            $q->whereBetween('bar_code', [intval($from), intval($to)]);
        } elseif (!empty($from)) {
            $q->where('bar_code', '=', $from);
        } elseif (!empty($to)) {
            $q->where('bar_code', '=', $to);
        }

        if ($inventar != "") {
            $q->where('inventar_number', '=', $inventar);
        }

//        $current_roles = Auth::user()->getRoleNames()->toArray();
//        $current_user = Auth::user()->profile;
//        if($current_user != null){
//            $q->where('organization_id', '=', $current_user->organization_id);
//        }

        $stores = $q->with(['book', 'organization', 'organization.translations', 'branch', 'branch.translations', 'department', 'department.translations'])->orderBy('id', 'desc')->paginate($perPage);


        // return view('book.inventar', compact('barcodes', 'from', 'to', 'inventar'));
        // $stores = BookInventar::active()->with(['book'])->paginate(20);
        return response()->json($stores, 200);
    }

    public function usersrfid($rfid_tag_id)
    {

        $q = User::query();
        if ($rfid_tag_id != "") {
            $q->where('rfid_tag_id', '=', $rfid_tag_id)
                ->orWhere(function ($query) use ($rfid_tag_id) {
                    $query->orWhere('inventar_number', '=', $rfid_tag_id);
                })->orWhere(function ($query) use ($rfid_tag_id) {
                    $query->orWhere('student_id_number', '=', $rfid_tag_id);
                });
        }
        $user = $q->with(['profile', 'activeDebtors', 'activeDebtors.book'])->orderBy('id', 'desc')->first();
        return response()->json($user, 200);
    }

    public function addBookDebtors(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'isNotGivenHome' => 'required|boolean',
            'userId' => 'required|integer|exists:users,id',
            'books' => 'required|array|min:1',
            'books.*.bookId' => 'required|integer|exists:books,id',
            'books.*.inventarNumberId' => 'required|integer|exists:book_inventars,id',
            'books.*.bookInformationId' => 'required|integer|exists:book_informations,id',
            'books.*.days' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }
        $user = User::find($request->get('userId'));
        if ($user == null) {
            return response()->json([
                'message' => 'User not found',
                'errors' => "bad requesr"
            ], 400);
        }

        $finalArray = array();
        $branch_id = null;
        $department_id = null;
        if ($user->profile) {
            $branch_id = $user->profile->branch_id;
            $department_id = $user->profile->department_id;
        }
        $books = $request->get('books');
        $isNotGivenHome = $request->get('isNotGivenHome');
        foreach ($books as $key => $value) {
            $qaytarish_vaqti = Carbon::today()->addDays($value['days']);

//            $qaytarish_vaqti = strtotime(date("Y-m-d") . "+ " . $value['days'] . " days");
            if ($isNotGivenHome){
                $qaytarish_vaqti = Carbon::today()->setTime(22, 0, 0);

//                $qaytarish_vaqti = strtotime(date("Y-m-d") . ' 22:00:00');
            }

            array_push(
                $finalArray,
                array(
                    'status' => Debtor::$GIVEN,
                    'taken_time' => Carbon::now(),
                    'return_time' => $qaytarish_vaqti,
                    'count_prolong' => 1,
                    'how_many_days' => $value['days'],
                    'reader_id' => $user->id,
                    'book_id' => $value['bookId'],
                    'book_information_id' => $value['bookInformationId'],
                    'book_inventar_id' => $value['inventarNumberId'],
                    'branch_id' => $branch_id,
                    'department_id' => $department_id,
                    'created_at' => Carbon::now(),
                    'created_by' => $user->id,
                    'is_not_given_home'=>$isNotGivenHome,
                )
            );

            BookInventar::changeStatus($value['inventarNumberId'], BookInventar::$GIVEN);
        };

        $debtors = Debtor::insert($finalArray);
        // If validation passes:
        return response()->json([
            'message' => 'saved',
            'data' => $debtors
        ], 200);

    }


    public function accept(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'userId' => 'required|integer|exists:users,id',
            'debtorId' => 'required|integer|exists:debtors,id',
            'inventarNumberId' => 'required|integer|exists:book_inventars,id',

        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }
        $user = User::find($request->get('userId'));

        $debtor = Debtor::find($request->get('debtorId'));

        if ($debtor != null) {
            $debtor->status = Debtor::$TAKEN;
            $debtor->returned_time = date("Y-m-d");
            $debtor->updated_at = \Carbon\Carbon::now();
            $debtor->updated_by = $user->id;
            $debtor->save();
            \App\Models\BookInventar::changeStatus($request->get('inventarNumberId'), BookInventar::$ACTIVE);
            $debtors = Debtor::where('reader_id', '=', $user->id)->where('status', '=', Debtor::$GIVEN)->orderBy('return_time', 'ASC')->get();
            return response()->json([
                'message' => 'saved',
                'data' => $debtors
            ], 200);
        }

        return response()->json([
            'message' => 'saved',
            'data' => "Qarzdorlik yo'q"
        ], 400);

    }

    public function acceptByRfid(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rfid_tag_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        $inventar = BookInventar::where('rfid_tag_id', '=', $request->get('rfid_tag_id'))->first();
        if ($inventar == null) {
            return response()->json([
                'message' => 'Book not found.',
                'errors' => "Book not found."
            ], 404);
        }


        $debtorHas = Debtor::where('book_inventar_id', '=', $inventar->id)->whereNull('returned_time')->first();

        if ($debtorHas != null) {
            $debtor = Debtor::find($debtorHas->id);
            $debtor->status = Debtor::$TAKEN;
            $debtor->returned_time = date("Y-m-d");
            $debtor->updated_at = \Carbon\Carbon::now();
            $debtor->save();
            \App\Models\BookInventar::changeStatus($debtor->book_inventar_id, BookInventar::$ACTIVE);
            return response()->json([
                'message' => 'saved',
                'data' => "success"
            ], 200);
        }

        return response()->json([
            'message' => 'not saved',
            'data' => "Kitob berilgani yo'q"
        ], 200);

    }


    public function getBooksByRfid(Request $request)
    {
        $request->validate([
            'rfid_tags' => 'required|array|min:1',
            'rfid_tags.*' => 'string'
        ]);


        $inventars = BookInventar::with(['book', 'organization', 'branch', 'department'])->whereIn('rfid_tag_id', $request->rfid_tags)->get();
        if ($inventars == null) {
            return response()->json([
                'message' => 'Book not found.',
                'errors' => "Book not found."
            ], 404);
        }

        return response()->json([
            'message' => 'success',
            'data' => $inventars
        ], 200);

    }


//    public function getBooksByRfidInventaries(Request $request)
//    {
//        $validator = Validator::make($request->all(), [
//            'branch_id' => 'required|integer',
//            'rfid_tags' => 'required|array|min:1',
//            'rfid_tags.*' => 'string'
//        ]);
//        if ($validator->fails()) {
//            return response()->json([
//                'message' => 'Validation failed',
//                'errors' => $validator->errors()
//            ], 422);
//        }
//
//        $inventars = BookInventar::with(['book', 'organization', 'branch', 'department'])->whereIn('rfid_tag_id', $request->rfid_tags)->get();
//        dd($inventars);
//        if ($inventars == null) {
//            return response()->json([
//                'message' => 'Book not found.',
//                'errors' => "Book not found."
//            ], 404);
//        }
//
//        return response()->json([
//            'message' => 'success',
//            'data' => $inventars
//        ], 200);
//
//    }

    public function getBooksByRfidInventaries(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'department_id' => 'required|integer',
            'rfid_tags' => 'required|array|min:1',
            'rfid_tags.*' => 'string'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $departmentId = $request->department_id;
        $requestedTags = $request->rfid_tags;

        $inventars = BookInventar::whereIn('rfid_tag_id', $requestedTags)->get();

        $foundTags = $inventars->pluck('rfid_tag_id')->toArray();
        $notFoundTags = array_values(array_diff($requestedTags, $foundTags));

        if ($inventars->isEmpty()) {
            return response()->json([
                'code' => null,
                'message' => 'No books found for the given RFID tags',
                'summary' => [
                    'total_requested' => count($requestedTags),
                    'total_books' => 0,
                    'correct_place' => 0,
                    'wrong_place' => 0,
                    'not_found_count' => count($notFoundTags),
                    'department_id' => $departmentId,
                ],
                'not_found_rfid_tags' => $notFoundTags,
                'data' => []
            ], 404);
        }

        DB::beginTransaction(); // ✅ Transaction start

        try {
            $code = BookInventar::generateNumber(InventorySession::count()+1);

            $inventorySession = InventorySession::create([
                'code' => $code,
                'department_id' => $departmentId,
                'started_at' => now(),
                'status' => 'processing',
            ]);

            $result = $inventars->map(function ($inventar) use ($departmentId, $inventorySession) {
                $isCorrect = $inventar->deportmetn_id == $departmentId;

                InventoryDetail::create([
                    'inventory_session_id' => $inventorySession->id,
                    'book_inventar_id' => $inventar->id,
                    'branch_id' => $inventar->branch_id,
                    'department_id' => $inventar->deportmetn_id,
                    'is_correct_place' => $isCorrect,
                ]);

                $inventar->is_correct_place = $isCorrect;
                return $inventar;
            });

            $inventorySession->update([
                'ended_at' => now(),
                'status' => 'completed'
            ]);

            DB::commit(); // ✅ Hammasi muvaffaqiyatli bo‘lsa — saqlanadi

        } catch (\Exception $e) {
            DB::rollBack(); // ❌ Xato bo‘lsa — bekor qilinadi
            return response()->json([
                'message' => 'An error occurred',
                'error' => $e->getMessage()
            ], 500);
        }

        $correctCount = $result->where('is_correct_place', true)->count();
        $incorrectCount = $result->where('is_correct_place', false)->count();

        return response()->json([
            'code' => $code,
            'message' => 'success',
            'summary' => [
                'total_requested' => count($requestedTags),
                'total_books' => $result->count(),
                'correct_place' => $correctCount,
                'wrong_place' => $incorrectCount,
                'department_id' => $departmentId,
                'not_found_count' => count($notFoundTags),
            ],
            'not_found_rfid_tags' => $notFoundTags,
        ], 200);
    }



    public function takenBookWithoutPermission(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'rfid_tag_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        $inventar = BookInventar::where('rfid_tag_id', '=', $request->get('rfid_tag_id'))->where('isActive', '!=', BookInventar::$GIVEN)->first();

        if ($inventar == null) {
            Log::warning('Book not found', [
                'rfid_tag_id' => $request->get('rfid_tag_id') ?? null,
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            return response()->json([
                'message' => 'Book not found.',
                'errors' => "Book not found."
            ], 404);
        }

        $data = [];
        $data['bar_code'] = $inventar->bar_code;
        $data['rfid_tag_id'] = $inventar->rfid_tag_id;
        $data['book_id'] = $inventar->book_id;
        $data['book_information_id'] = $inventar->book_information_id;
        $data['book_inventar_id'] = $inventar->id;
        $data['organization_id'] = $inventar->organization_id;
        $data['branch_id'] = $inventar->branch_id;
        $data['deportmetn_id'] = $inventar->deportmetn_id;

        $bookTakenWithoutPermission = BookTakenWithoutPermission::create($data);

        return response()->json([
            'message' => 'saved',
            'data' => $bookTakenWithoutPermission
        ], 200);


    }


}
