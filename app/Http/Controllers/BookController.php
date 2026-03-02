<?php

namespace App\Http\Controllers;

use App\Exports\BooksWithIncentarsExport;
use App\Exports\BooksWithInventarsExport;
use App\Exports\ExportBooks;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookAccessType;
use App\Models\BookFileType;
use App\Models\BookInformation;
use App\Models\BookInventar;
use App\Models\BookLanguage;
use App\Models\BooksType;
use App\Models\BookSubject;
use App\Models\BookText;
use App\Models\BookTextType;
use App\Models\Branch;
use App\Models\Debtor;
use App\Models\Department;
use App\Models\Depository;
use App\Models\Import;
use App\Models\Organization;
use App\Models\Resource;
use App\Models\Subject;
use App\Models\Where;
use App\Models\Who;
use App\Services\BookFilterService;
use App\Services\BookStoreService;
use App\Traits\HandlesFiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Exception;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Class BookController
 * @package App\Http\Controllers
 */
class BookController extends Controller
{
    use HandlesFiles;

    protected $bookStoreService;

    /**
     * create a new instance of the class
     *
     * @return void
     */
    function __construct(BookStoreService $bookStoreService)
    {
        $this->middleware(['role:SuperAdmin|Admin|Manager']);
        $this->bookStoreService = $bookStoreService;

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index($language, Request $request, BookFilterService $filterService)
    {
        $request->merge([
            'organization_id' => $request->input('organization_id', 1),
            'status' => $request->input('status', 1),
        ]);

        $q = Book::query()->select(['id', 'organization_id', 'branch_id', 'status', 'ISBN', 'dc_title', 'dc_date', 'published_year', 'location_index', 'dc_authors', 'books_type_id', 'book_language_id', 'image_path', 'full_text_path']);
        $current_user = Auth::user()->profile;

        $userHasRoleSuperAdmin=Auth::user()->hasRole('SuperAdmin');

        $filterService->applyFilters($q, $request, $current_user);

        $locale = app()->getLocale();

        $page = request()->get('page', 1);
        $perPage = 15;

        $books = $q->withCount([
                'bookInventar'
            ])
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        $bookTypes = $this->cachedList(BooksType::class, "book_types", $locale);
        $bookLanguages = $this->cachedList(BookLanguage::class, "book_languages", $locale);
        $bookTexts = $this->cachedList(BookText::class, "book_texts", $locale);
        $bookTextTypes = $this->cachedList(BookTextType::class, "book_text_types", $locale);
        $bookAccessTypes = $this->cachedList(BookAccessType::class, "book_access_types", $locale);
        $bookFileTypes = $this->cachedList(BookFileType::class, "book_file_types", $locale);
        $bookSubjects = $this->cachedList(BookSubject::class, "book_subjects", $locale);
        $subjects = $this->cachedList(Subject::class, "subjects", $locale);
        $organizations = $this->cachedList(Organization::class, "organizations", $locale);

        return view('book.index', [
            'books' => $books,
            'bookSubjects' => $bookSubjects,
            'organizations' => $organizations,
            'bookTypes' => $bookTypes,
            'bookLanguages' => $bookLanguages,
            'bookTexts' => $bookTexts,
            'bookTextTypes' => $bookTextTypes,
            'bookAccessTypes' => $bookAccessTypes,
            'bookFileTypes' => $bookFileTypes,
            'subjects' => $subjects,
            'request' => $request,
            'current_user' => $current_user,
            'userHasRoleSuperAdmin' => $userHasRoleSuperAdmin,

            // 🔥 filteringda ishlatiladigan inputlar
            'keyword' => $request->keyword ?? '',
            'id' => $request->id ?? '',
            'isbn' => $request->isbn ?? '',
            'title' => $request->title ?? '',
            'muallif' => $request->muallif ?? '',
            'location_index' => $request->location_index ?? '',
            'dc_date' => $request->dc_date ?? '',
            'status' => $request->status ?? 1,
            'book_bookType_id' => $request->books_type_id ?? '',
            'book_bookLanguage_id' => $request->book_language_id ?? '',
            'book_bookText_id' => $request->book_text_id ?? '',
            'book_bookTextType_id' => $request->book_text_type_id ?? '',
            'book_access_type_id' => $request->book_access_type_id ?? '',
            'book_file_type_id' => $request->book_file_type_id ?? '',
            'book_subject_id' => $request->subject_id ?? '',
            'organization_id' => $request->organization_id ?? 1,
            'fields_science_id' => $request->fields_science_id ?? '',
            'book_author_id' => $request->book_author_id ?? '',
            'show_accardion' => true,
        ])->with('i', ($page - 1) * $books->perPage());
    }

    private function cachedList($model, $prefix, $locale)
    {
        return Cache::remember("{$prefix}_{$locale}", 86400, function () use ($model, $locale) {
            return $model::active()->translatedIn($locale)->listsTranslations('title')->pluck('title', 'id');
        });
    }


    public function export($language, Request $request)
    {
        $file_name = 'book_' . date('Y_m_d_H_i_s') . '.xlsx';
        return Excel::download(new ExportBooks($request), $file_name);
    }

    public function exportWithInventars($language, Request $request)
    {
        $file_name = 'book_' . date('Y_m_d_H_i_s') . '.xlsx';
        return Excel::download(new BooksWithInventarsExport($request), $file_name);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function create()
    {
        $book = new Book();
        $bookSubjects = BookSubject::getCache(function () {
            return BookSubject::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookAuthors = Author::getCache(function () {
            return Author::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookTypes =  BooksType::getCache(function () {
            return BooksType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookLanguages = BookLanguage::getCache(function () {
            return BookLanguage::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookTexts = BookText::getCache(function () {
            return BookText::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookTextTypes =  BookTextType::getCache(function () {
            return BookTextType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookAccessTypes = BookAccessType::getCache(function () {
            return BookAccessType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookFileTypes = BookFileType::getCache(function () {
            return BookFileType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        $subjects = Subject::getCache(function () {
            return Subject::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $wheres = Where::getCache(function () {
            return Where::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $whos =  Who::getCache(function () {
            return Who::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $book->price = 0;
        $book->betlar_soni = 0;
        $import = null;
        $resource = null;
        return view('book.create', compact('import', 'resource', 'book', 'bookSubjects', 'bookAuthors', 'bookTypes', 'bookLanguages', 'bookTexts', 'bookTextTypes', 'bookAccessTypes', 'bookFileTypes', 'subjects', 'wheres', 'whos'));
    }

    public function inventarstorage(Request $request)
    {
        $inventar_id = $request->input('inventar_id');
        $comment = $request->input('comment');
        $inventar = BookInventar::find($inventar_id);

        if ($inventar) {
            try {
                $data = [
                    'comment' => $comment,
                    'inventar_number' => $inventar->inventar_number,
                    'bar_code' => $inventar->bar_code,
                    'book_id' => $inventar->book_id,
                    'book_information_id' => $inventar->book_information_id,
                    'book_inventar_id' => $inventar->id,
                    'organization_id' => $inventar->organization_id,
                    'branch_id' => $inventar->branch_id,
                    'department_id' => $inventar->deportmetn_id,
                ];
                $depository = Depository::create($data);

//                BookInventar::changeStatus($inventar->id, BookInventar::$WAREHOUSE);
                toast(__('Successfully saved'), 'success');
                $inventar->isActive = BookInventar::$WAREHOUSE;
                $inventar->save();
                return redirect()->back();
            } catch (Exception $e) {
                return $e->getMessage();
            }
        }
    }

    public function changeDep(Request $request)
    {
        $inventar_id = $request->input('inventar_id');
        $department_id = $request->input('department_id');

        $inventar = BookInventar::find($inventar_id);
        if ($inventar) {
            try {

                $bookInformation = BookInformation::find($inventar->book_information_id);

                if ($inventar->deportmetn_id != $department_id) {
                    $book = Book::find($inventar->book_id);

                    if ($book != null){
                        $book->deportment_id = $department_id;
                        $book->save();
                    }

                    $input = [
                        'isActive' => true,
                        'organization_id' => $inventar->organization_id,
                        'summarka_raqam' => $bookInformation->summarka_raqam,
                        'arrived_year' => $bookInformation->arrived_year,
                        'kutubxonada_bor' => $bookInformation->kutubxonada_bor,
                        'elektronni_bor' => $bookInformation->elektronni_bor,
                        'branch_id' => $inventar->branch_id,
                        'deportmetn_id' => $department_id,
                        'book_id' => $inventar->book_id,
                    ];
                    $oldBookInformation = BookInformation::where('book_id', '=', $inventar->book_id)->where('deportmetn_id', '=', $department_id)->first();
                    if ($oldBookInformation == null){
                        $bookInformation = BookInformation::create($input);
                        $inventar->book_information_id = $bookInformation->id;
                    }else{
                        $inventar->book_information_id = $oldBookInformation->id;
                    }


                    $inventar->deportmetn_id = $department_id;
                    $inventar->save();
                    toast(__('Successfully saved'), 'success');
                }

                return redirect()->back();
            } catch (Exception $e) {
                return $e->getMessage();
            }
        }
    }

    public function store(Request $request)
    {

        $request->validate(
            [
                'dc_title' => 'required|min:3',
                'dc_date' => 'required',
                'betlar_soni' => 'required',
                'books_type_id' => 'required',
                'price' => 'required',
                'file' => 'mimetypes:image/jpeg,image/png,image/jpg',
            ],
            [
                'dc_title.required' => __('The :attribute field is required.'),
                'dc_authors.required' => __('The :attribute field is required.'),
                'dc_date.required' => __('The :attribute field is required.'),
                'betlar_soni.required' => __('The :attribute field is required.'),
                'books_type_id.required' => __('The :attribute field is required.'),
                'price.required' => __('The :attribute field is required.'),
                'authors_mark.required' => __('The :attribute field is required.'),
                'file.mimetypes' => __('The :attribute turi: image/jpeg, image/png, image/jpg lardan biri boʻlishi shart.'),
            ],
            [
                'dc_title' => __('Dc Title'),
                'dc_authors' => __('Dc Authors'),
                'dc_date' => __('Dc Date'),
                'betlar_soni' => __('Betlar Soni'),
                'books_type_id' => __('Books Type'),
                'price' => __('Price'),
                'authors_mark' => __("Author's mark"),
                'file' => __("Book face image"),
            ]
        );

        // 1) Muallif va predmetlar
        $prep = $this->bookStoreService->prepareAuthorsAndSubjects($request);

        // 2) Fayllar
        $image_path = $this->bookStoreService->uploadImage($request->file('file'));
        $import = Import::find($request->input('import_id'));
        $resource = Resource::find($request->input('resource_id'));

        $fullTextData = $this->bookStoreService->uploadFullText($request->file('full_text'), $import);

        // 3) Yig‘ilgan input
        $data = [
            'dc_title' => $request->input('dc_title'),
            'location_index' => $request->input('location_index'),
            'dc_subjects' => json_encode($prep['subjects']),
            'dc_creators' => json_encode($prep['authors']),
            'dc_authors' => json_encode($prep['authors']),
            'dc_UDK' => $request->input('dc_UDK'),
            'dc_BBK' => $request->input('dc_BBK'),
            'dc_source' => $request->input('dc_source'),
            'dc_publisher' => $request->input('dc_publisher'),
            'dc_published_city' => $request->input('dc_published_city'),
            'ISBN' => $request->input('ISBN'),
            'dc_description' => $request->input('dc_description'),
            'dc_date' => $request->input('dc_date'),
            'betlar_soni' => $request->input('betlar_soni'),
            'price' => $request->input('price'),
            'status' => $request->input('status'),
            'published_year' => $request->input('dc_date'),
            'image_path' => $image_path,
            'books_type_id' => $request->input('books_type_id'),
            'book_language_id' => $request->input('book_language_id'),
            'book_text_id' => $request->input('book_text_id'),
            'book_text_type_id' => $request->input('book_text_type_id'),
            'book_access_type_id' => $request->input('book_access_type_id'),
            'book_file_type_id' => $request->input('book_file_type_id'),
            'subject_id' => $request->input('subject_id'),
            'where_id' => $request->input('where_id'),
            'who_id' => $request->input('who_id'),
            'authors_mark' => $request->input('authors_mark'),
            'circulation' => $request->input('circulation'),
            'printing_plate' => $request->input('printing_plate'),
            'full_text_path' => $fullTextData['full_text_path'],
            'file_format' => $fullTextData['file_format'],
            'file_format_type' => $fullTextData['file_format_type'],
            'file_size' => $fullTextData['file_size'],
            'extra1' => $prep['extra1'],
            'parallel_title' => $request->input('parallel_title'),
            'translation_title' => $request->input('translation_title'),
        ];
        if ($import != null) {
            $import->status = 2;
            $import->save();
        }
        if ($resource != null) {
            $resource->status = 2;
            $resource->save();
        }

        $book = $this->bookStoreService->create($data);

        toast(__('Successfully saved'), 'success');
        return redirect()->to(app()->getLocale() . '/admin/books/' . $book->id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($language, $id)
    {
        $book = Book::find($id);
        $bookSubjects = BookSubject::getCache(function () {
            return BookSubject::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookAuthors = Author::getCache(function () {
            return Author::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookTypes =  BooksType::getCache(function () {
            return BooksType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookLanguages = BookLanguage::getCache(function () {
            return BookLanguage::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookTexts = BookText::getCache(function () {
            return BookText::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookTextTypes =  BookTextType::getCache(function () {
            return BookTextType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookAccessTypes = BookAccessType::getCache(function () {
            return BookAccessType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $bookFileTypes = BookFileType::getCache(function () {
            return BookFileType::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });

        $subjects = Subject::getCache(function () {
            return Subject::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $wheres = Where::getCache(function () {
            return Where::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $whos =  Who::getCache(function () {
            return Who::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        // $book->dc_authors = \App\Models\Author::GetIdByJsonName($book->dc_authors);
        $book->dc_authors = \App\Models\Author::GetStringNameByJsonName($book->dc_authors);
        $book->dc_subjects = \App\Models\BookSubject::GetIdByJsonName($book->dc_subjects);
        $import = null;

        return view('book.edit', compact('import', 'book', 'bookSubjects', 'bookAuthors', 'bookTypes', 'bookLanguages', 'bookTexts', 'bookTextTypes', 'bookAccessTypes', 'bookFileTypes', 'subjects', 'wheres', 'whos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Book $book
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $language, Book $book)
    {
        // ✅ 1. Validatsiya
        $request->validate(
            [
                'dc_title' => 'required|min:3',
                'dc_date' => 'required',
                'betlar_soni' => 'required',
                'books_type_id' => 'required',
                'price' => 'required',
                'file' => 'mimetypes:image/jpeg,image/png,image/jpg',
            ],
            [
                'dc_title.required' => __('The :attribute field is required.'),
                'dc_authors.required' => __('The :attribute field is required.'),
                'dc_date.required' => __('The :attribute field is required.'),
                'betlar_soni.required' => __('The :attribute field is required.'),
                'books_type_id.required' => __('The :attribute field is required.'),
                'price.required' => __('The :attribute field is required.'),
                'authors_mark.required' => __('The :attribute field is required.'),
                'file.mimetypes' => __('The :attribute turi: image/jpeg, image/png, image/jpg lardan biri boʻlishi shart.'),
            ],
            [
                'dc_title' => __('Dc Title'),
                'dc_authors' => __('Dc Authors'),
                'dc_date' => __('Dc Date'),
                'betlar_soni' => __('Betlar Soni'),
                'books_type_id' => __('Books Type'),
                'price' => __('Price'),
                'authors_mark' => __("Author's mark"),
                'file' => __("Book face image"),
            ]
        );

        // ✅ 2. Muallif va predmetlarni tayyorlash
        $prep = $this->bookStoreService->prepareAuthorsAndSubjects($request);

        // ✅ 3. Rasmni yangilash (eskisini o‘chirish bilan)
        $image_path = $book->image_path;
        if ($request->hasFile('file')) {
            $this->deleteFile($book->image_path); // trait orqali o‘chirish
            $image_path = $this->bookStoreService->uploadImage($request->file('file'));
        }

        // ✅ 4. FullText faylni yangilash yoki eski importdan olish
        $import = Import::find($request->input('import_id'));
        $fullTextData = [];
        if ($request->hasFile('full_text')) {
            $this->deleteFile($book->full_text_path); // trait orqali o‘chirish
            $fullTextData = $this->bookStoreService->uploadFullText(
                $request->file('full_text'),
                $import ?? $book
            );
        }else{
            $fullTextData = [
                'full_text_path' => $book->full_text_path,
                'file_format' => $book->file_format,
                'file_format_type' => $book->file_format_type,
                'file_size' => $book->file_size,
            ];
        }


        // ✅ 5. Yangilanish uchun ma'lumotlar
        $data = [
            'dc_title' => $request->input('dc_title'),
            'location_index' => $request->input('location_index'),

            'dc_subjects' => json_encode($prep['subjects']),
            'dc_creators' => json_encode($prep['authors']),
            'dc_authors' => json_encode($prep['authors']),

            'dc_UDK' => $request->input('dc_UDK'),
            'dc_BBK' => $request->input('dc_BBK'),
            'dc_source' => $request->input('dc_source'),
            'dc_publisher' => $request->input('dc_publisher'),
            'dc_published_city' => $request->input('dc_published_city'),
            'ISBN' => $request->input('ISBN'),
            'dc_description' => $request->input('dc_description'),
            'dc_date' => $request->input('dc_date'),
            'betlar_soni' => $request->input('betlar_soni'),
            'price' => $request->input('price'),
            'status' => $request->input('status'),
            'published_year' => $request->input('dc_date'),

            'image_path' => $image_path,
            'books_type_id' => $request->input('books_type_id'),
            'book_language_id' => $request->input('book_language_id'),
            'book_text_id' => $request->input('book_text_id'),
            'book_text_type_id' => $request->input('book_text_type_id'),
            'book_access_type_id' => $request->input('book_access_type_id'),
            'book_file_type_id' => $request->input('book_file_type_id'),
            'subject_id' => $request->input('subject_id'),
            'where_id' => $request->input('where_id'),
            'who_id' => $request->input('who_id'),
            'authors_mark' => $request->input('authors_mark'),
            'circulation' => $request->input('circulation'),
            'printing_plate' => $request->input('printing_plate'),

            // ✅ FullText
            'full_text_path' => $fullTextData['full_text_path'],
            'file_format' => $fullTextData['file_format'],
            'file_format_type' => $fullTextData['file_format_type'],
            'file_size' => $fullTextData['file_size'],

            // ✅ Qo‘shimcha
            'extra1' => $prep['extra1'],
            'parallel_title' => $request->input('parallel_title'),
            'translation_title' => $request->input('translation_title'),
        ];

        // ✅ 6. Servis orqali yangilash
        $this->bookStoreService->update($book, $data);

        // ✅ 7. Import statusini o‘zgartirish (agar bo‘lsa)
        if ($import) {
            $import->status = 2;
            $import->save();
        }

        // ✅ 8. Javob
        toast(__('Updated successfully.'), 'success');
        return redirect()->back();
    }


    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($language, $id, Request $request)
    {
        $book = Book::with(['bookFileType', 'bookFileType.translation', 'booksType', 'booksType.translation', 'bookLanguage.translations'])->find($id);

        $previous_page = $request->get('previous_page');

        return view('book.show', compact('book', 'previous_page'));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function inventarshow($language, $id, Request $request)
    {
        $perPage = 20;
        $bookInventar = BookInventar::find($id);
        $book_id = trim($request->get('book_id'));

        if ($bookInventar != null && $book_id != null) {
            $debtors = Debtor::where('book_inventar_id', '=', $bookInventar->id)->orderBy('status', 'asc')->paginate($perPage);
            $book = Book::find($book_id);
            $book_information = BookInformation::where('book_id', '=', $book_id)->first();

            return view('book.debtors', compact('bookInventar', 'debtors', 'book', 'book_information'));
        } else {
            abort(404);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function inventarremove($language, $id, Request $request)
    {
        $bookInventar = BookInventar::find($id)->delete();

        toast(__('Deleted successfully.'), 'info');
        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function printinventar($language, $id, Request $request)
    {
        $from = trim($request->get('from'));
        $to = trim($request->get('to'));
        $type = trim($request->get('type'));

        $inventar = trim($request->get('inventar'));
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
        if (empty($from) && empty($to) && $id != null) {
            $q->where('id', $id);
        }

        $bookInventars = $q->with(['book', 'branch', 'branch.translations', 'department', 'department.translations'])->orderBy('id', 'desc')->get();
        $perPage = 10;
        if ($id == 'barcode') {
            $qq = BookInventar::query();

            $page = $request['page'] ?? 1;

            $paginator = $qq->orderBy('id', 'desc')->orderBy('bar_code', 'DESC')->paginate($perPage, ['*'], 'page', $page);

            $bookInventars = $paginator->getCollection()->map(function ($item) use ($page) {
                $item->page_number = $page;

                return $item;
            });
            return view('pdf.inventarall', compact('bookInventars'));
        } elseif ($id == 'printer') {
            $qq = BookInventar::query();

            $page = $request['page'] ?? 1;

            $paginator = $qq->orderBy('id', 'desc')->paginate($perPage, ['*'], 'page', $page);

            $bookInventars = $paginator->getCollection()->map(function ($item) use ($page) {
                $item->page_number = $page;

                return $item;
            });

            $pdf = Pdf::loadView('pdf.inventarallpdf', compact('bookInventars'))
                ->setPaper('a4'); // you can set label size too

            return $pdf->download('labels.pdf'); // or ->stream() for browser

            return view('pdf.inventarallpdf', compact('bookInventars'));
        } elseif ($bookInventars != null) {

            if ($type=='printer'){
                $pdf = Pdf::loadView('pdf.inventarallpdf', compact('bookInventars'))
                    ->setPaper('a4'); // you can set label size too
                return $pdf->download('labels.pdf'); // or ->stream() for browser
            }else{
                return view('pdf.inventarall', compact('bookInventars'));
            }


        } else {
            $bookInventar = BookInventar::where('id', $id)->firstOrFail();

            return view('pdf.inventarone', compact('bookInventar'));
        }
    }

    public function inventarByBookId($language, $id, Request $request)
    {
        $book_id = trim($request->get('book_id'));

        $q = BookInventar::query();


        if ($book_id != "") {
            $q->where('book_id', '=', $book_id);
        }
        $bookInventars = $q->with(['book', 'branch', 'branch.translations', 'department', 'department.translations'])->orderBy('id', 'desc')->get();

        if ($id == 1) {
            $pdf = Pdf::loadView('pdf.inventarallpdf', compact('bookInventars'))
                ->setPaper('a4', 'landscape'); // you can set label size too

            return $pdf->download('labels.pdf'); // or ->stream() for browser

//            return view('pdf.inventarallpdf', compact('bookInventars'));
        } else {
            return view('pdf.inventarall', compact('bookInventars'));
        }
    }

    public function rfidshow($language, $rfid_tag_id, Request $request)
    {
        $q = BookInventar::query();


        if ($rfid_tag_id != "") {
            $q->where('rfid_tag_id', '=', $rfid_tag_id);
        }

        $bookInventar = $q->with(['book', 'branch', 'branch.translations', 'department', 'department.translations', 'book.booksType', 'book.booksType.translations', 'book.bookFileType.translations', 'book.bookLanguage.translations',])->orderBy('id', 'desc')->first();

        return view('book.rfidshow', compact('bookInventar', 'rfid_tag_id'));
    }

    public function removerfid($language, $inventarId, Request $request)
    {
        $inventar = BookInventar::find($inventarId);
        if ($inventar != null) {
            $inventar->rfid_tag_id = null;
            $inventar->save();
            toast(__('Successfully saved'), 'info');
            return back();

        } else {
            toast(__('Item not found!'), 'danger');
            return back();

        }

    }

    public function addrfidinventar($language, $id, Request $request)
    {
        $rfid_tag_id = trim($request->get('rfid_tag_id'));

        $oldInventar = BookInventar::where('rfid_tag_id', '=', $rfid_tag_id)->first();
        if ($oldInventar != null) {

            toast(__('This data has already exist please fill another one!'), 'danger');
            return back();
        } else {
            $bookInventar = BookInventar::find($id);
            $bookInventar->rfid_tag_id = $rfid_tag_id;
            $bookInventar->save();
            toast(__('Successfully saved'), 'info');
            return back();
        }


    }

    public function rfidgive($language, $rfid_tag_id, $book_id, Request $request)
    {
        $organization_id = null;
        $inventarNumber = $request->input('inventarNumber');

        $branch_id = null;
        $department_id = null;
        $book_informations = null;

        $book = Book::find($book_id);

        $roles = Auth::user()->getRoleNames()->toArray();
        if (count($roles) > 0) {
            $user = Auth::user()->profile;
            if ($user != null) {
                $organization_id = $user->organization_id;
                $branch_id = $user->branch_id;
                $department_id = $user->department_id;
            }
        }

        if (in_array('SuperAdmin', $roles)) {
            $book_informations = BookInformation::where('book_id', '=', $book_id)->get();
        } else {
            $book_informations = BookInformation::where('book_id', '=', $book_id)->where('organization_id', $organization_id)->get();
        }

//        if ($rfid_tag_id != "") {
//            $q->where('rfid_tag_id', '=', $rfid_tag_id);
//        }
        $qInventar = BookInventar::query();
        if ($inventarNumber != null) {
            $qInventar->where('inventar_number', '=', $inventarNumber);
        }

        $bookinventars = $qInventar->with(['organization'])->where('book_id', '=', $book_id)->with(['book', 'branch', 'branch.translations', 'department', 'department.translations', 'book.booksType', 'book.booksType.translations', 'book.bookFileType.translations'])->orderBy('id', 'desc')->paginate(20);

        return view('book.rfidgive', compact('book', 'rfid_tag_id', 'book_id', 'bookinventars', 'book_informations', 'organization_id'));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function inventaronebarcode($language, $id, Request $request)
    {
        $from = trim($request->get('from'));
        $to = trim($request->get('to'));
        $book_information = trim($request->get('book_information'));

        if (!empty($from) && !empty($to)) {
            $bookInventars = BookInventar::whereBetween('bar_code', [intval($from), intval($to)])->orderBy('bar_code', 'DESC')->get();

        } elseif (!empty($book_information)) {
            $bookInventars = BookInventar::where('book_information_id', $book_information)->orderBy('bar_code', 'DESC')->get();
        } else {
            $bookInventars = BookInventar::find($id);
        }

        return view('pdf.inventarall', compact('bookInventars'));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function inventar($language, Request $request)
    {
        $from = trim($request->get('from'));
        $status = trim($request->get('status'));
        if ($status < 0) {
            $status = null;
        }
        $to = trim($request->get('to'));
        $inventar = trim($request->get('inventar'));
        $page = trim($request->get('page'));

        $perPage = 10;
        $q = BookInventar::query();

        $organization_id = trim($request->get('organization_id'));
        $branch_id = trim($request->get('branch_id'));
        $department_id = trim($request->get('department_id'));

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
        if ($status != "") {
            $q->where('isActive', '=', $status);
        }

        $current_roles = Auth::user()->getRoleNames()->toArray();
        $current_user = Auth::user()->profile;

        if ($organization_id == null && $current_user != null) {
            $q->where('organization_id', '=', $current_user->organization_id);
        } else {
            $q->where('organization_id', '=', $organization_id);
        }

        if ($branch_id != null) {
            $q->where('branch_id', '=', $branch_id);

        }

        if ($department_id != null) {
            $q->where('deportmetn_id', '=', $department_id);
        }
        $locale = app()->getLocale();

        $organizations = $this->cachedList(Organization::class, "organizations", $locale);
//        $branches = $this->cachedList(Branch::class, "branches", $locale);
//        $departments = $this->cachedList(Department::class, "departments", $locale);
        $branches =  Branch::getCache(function ($current_user) {

            if($current_user->organization_id != null){
                return Branch::with('translations')
                    ->active()
                    ->translatedIn(app()->getLocale())
                    ->where('organization_id', '=', $current_user->organization_id)
                    ->listsTranslations('title')
                    ->pluck('title', 'id');
            }else{
                return Branch::with('translations')
                    ->active()
                    ->translatedIn(app()->getLocale())
                    ->listsTranslations('title')
                    ->pluck('title', 'id');
            }

        });
        $departments = Department::getCache(function ($current_user) {

            if($current_user->organization_id != null){
                return Department::with('translations')
                    ->active()
                    ->translatedIn(app()->getLocale())
                    ->where('organization_id', '=', $current_user->organization_id)
                    ->listsTranslations('title')
                    ->pluck('title', 'id');
            }else{
                return Department::with('translations')
                    ->active()
                    ->translatedIn(app()->getLocale())
                    ->listsTranslations('title')
                    ->pluck('title', 'id');
            }
        });

        $barcodes = $q->with(['book', 'organization', 'organization.translations', 'branch', 'branch.translations', 'department', 'department.translations'])->orderBy('id', 'desc')->paginate($perPage);
        return view('book.inventar', compact('barcodes', 'from', 'to', 'inventar', 'status', 'organizations', 'branches', 'departments', 'organization_id', 'branch_id', 'department_id', 'perPage', 'page', 'request'));
    }

    public function deleteInventarAll($language, Request $request)
    {
        $from = trim($request->get('from'));
        $to = trim($request->get('to'));
        $inventar = trim($request->get('inventar'));

// ❗ from va to ikkalasi ham bo‘sh bo‘lsa — delete yo‘q
        if ($from === '' && $to === '') {
            toast(__('Please enter From or To barcode'), 'error');
            return redirect()->route('admin.inventar', app()->getLocale());
        }

        $q = BookInventar::query();

// barcode bo‘yicha majburiy filter
        if ($from !== '' && $to !== '') {
            $q->whereBetween('bar_code', [(int)$from, (int)$to]);
        } elseif ($from !== '') {
            $q->where('bar_code', (int)$from);
        } elseif ($to !== '') {
            $q->where('bar_code', (int)$to);
        }

// inventar — ixtiyoriy filter
        if ($inventar !== '') {
            $q->where('inventar_number', $inventar);
        }

// ❗ Ikkinchi darajali himoya (PRO level)
        if (empty($q->getQuery()->wheres)) {
            toast(__('Unsafe delete blocked'), 'error');
            return redirect()->route('admin.inventar', app()->getLocale());
        }

        DB::transaction(function () use ($q) {
            $q->delete();
        });

        toast(__('Deleted successfully'), 'error');
        return redirect()->route('admin.inventar', app()->getLocale());

    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function addinventar($language, $id, $book_information_id)
    {

        $book = Book::find($id);
        if ($book != null) {

            return view('book.addinventar', compact('book', 'book_information_id'));
        } else {
            toast(__('Nothing found'), 'danger');
            return back();
        }
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id, Request $request)
    {
        $type = $request->input('type');


        if ($type == null) {
            $book = Book::find($id);
            $book->status = false;
            $book->save();
            toast(__('Deleted successfully.'), 'info');

            return redirect()->route('books.index', app()->getLocale());
        } elseif ($type == 'DELETE_FILE') {
            $book = Book::find($id);
            $book->full_text_path = null;
            $book->file_format = null;
            $book->file_format_type = null;
            $book->file_size = null;
            $book->save();
            // $booksType->isActive=false;
            // $booksType->Save();
            toast(__('Deleted successfully.'), 'info');
            return back();
        }

        return back();
    }

    /**
     * Write code on Method
     *
     * @return response()
     */
    public function delete($language, $id, Request $request)
    {
        $type = $request->input('type');
        if (Auth::user()->hasRole('SuperAdmin')) {

            // BooksType::find($id)->delete();
            $book = Book::find($id);
            if ($type == 'DELETE') {
                // Book::find($id)->delete();
                $book = Book::find($id);

                if (Storage::disk('public')->exists($book->full_text_path)) {
                    Storage::disk('public')->delete($book->full_text_path);
                }
                $book->delete();
                // $booksType->isActive=false;
                // $booksType->Save();


                toast(__('Deleted successfully.'), 'info');
                return back();
            } elseif ($type == 'DELETE_FULL_FROM_SERVER') {
                $book = Book::find($id);

                if (Storage::disk('public')->exists($book->full_text_path)) {
                    Storage::disk('public')->delete($book->full_text_path);

                    $book->full_text_path = null;
                    $book->file_format = null;
                    $book->file_format_type = null;
                    $book->file_size = null;
                    $book->save();
                    toast(__('Deleted successfully.'), 'info');
                    return back();
                } else {
                    toast(__('File not Found.'), 'danger');
                    return back();
                }

            } else {
                return view('book.show', compact('book'));
            }
        } else {
            toast(__('You are not SuperAdmin'), 'danger');
            return back();
        }
    }
}
