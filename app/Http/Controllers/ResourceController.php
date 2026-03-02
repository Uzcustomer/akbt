<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookAccessType;
use App\Models\BookFileType;
use App\Models\BookLanguage;
use App\Models\BooksType;
use App\Models\BookSubject;
use App\Models\BookText;
use App\Models\BookTextType;
use App\Models\Resource;
use App\Models\Subject;
use App\Models\Where;
use App\Models\Who;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Class ResourceController
 * @package App\Http\Controllers
 */
class ResourceController extends Controller
{

    function __construct()
    {
        $this->middleware(['role:SuperAdmin|Admin|Manager|Accountant']);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index($language, Request $request)
    {
        $q = Resource::query();

        $keyword = trim($request->get('keyword'));
        $status = $request->input('status', 99);
        $from = $request->get('from') ?: null;
        $to = $request->get('to') ?: date('Y-m-d');
        $perPage = 20;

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

        if ($status != null && $status != 99) {
            $q->where('status', '=', $status);
        }

        if ($keyword != null) {
            $q->where('title', 'like', '%' . $keyword . '%')->orWhere('authors', 'like', '%' . $keyword . '%')->orWhere('ksu', 'like', '%' . $keyword . '%');
        }
// created_at filter
        if ($startMonth !== null) {
            $q->whereBetween('created_at', [$startMonth, $endMonth]);
        }
        $resources = $q->with(['genType', 'genType.translation'])->orderBy('id', 'desc')->paginate($perPage);

        return view('resource.index', compact('resources', 'keyword', 'status', 'from', 'to'))
            ->with('i', (request()->input('page', 1) - 1) * $resources->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
//    public function create()
//    {
//        $resource = new Resource();
//        return view('resource.create', compact('resource'));
//    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Resource::rules());

        $resource = Resource::create(Resource::GetData($request));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('resources.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function show($language, $id)
    {
        $resource = Resource::find($id);

        return view('resource.show', compact('resource'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function edit($language, $id)
    {
        $resource = Resource::find($id);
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
        $bookTypes = BooksType::getCache(function () {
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
        $book->dc_title = ($resource->title) ? $resource->title : $resource->id;
//        $book->dc_UDK = $resource->UDK;

//        $book->dc_publisher = $resource->publisher_id ? $resource->publisher->title : '';

        $book->dc_published_city = $resource->published_city;
        $book->dc_date = $resource->published_year;
        $book->published_year = $resource->published_year;
//        $book->dc_description = $resource->description;
//        $book->authors_mark = $resource->authors_mark;
//
//        $book->ISBN = $resource->ISBN;
//        $book->betlar_soni = $resource->betlar_soni;
        $book->price = $resource->price;
        $book->dc_authors = $resource->authors;
        $book->book_language_id = $resource->book_language_id;
        $book->book_text_id = $resource->book_text_id;
        $import = null;
        return view('book.create', compact('resource', 'book', 'import', 'bookSubjects', 'bookAuthors', 'bookTypes', 'bookLanguages', 'bookTexts', 'bookTextTypes', 'bookAccessTypes', 'bookFileTypes', 'subjects', 'wheres', 'whos'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  Resource $resource
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, Resource $resource)
    {

        request()->validate(Resource::rules());

        $resource->update(Resource::GetData($request));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('resources.index', app()->getLocale());
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
//        $resource = Resource::find($id)->delete();

        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('resources.index', app()->getLocale());
    }
}
