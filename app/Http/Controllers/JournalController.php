<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\BookAccessType;
use App\Models\BookFileType;
use App\Models\BookLanguage;
use App\Models\BooksType;
use App\Models\BookSubject;
use App\Models\BookText;
use App\Models\BookTextType;
use App\Models\Journal;
use App\Models\Organization;
use Illuminate\Http\Request;

/**
 * Class JournalController
 * @package App\Http\Controllers
 */
class JournalController extends Controller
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
        $perPage = 20;
        $keyword = trim($request->get('keyword'));
        $q = Journal::query();
        if ($keyword != null) {
            $q->whereHas('translations', function ($query) use ($keyword) {
                if ($keyword) {
                    $query->where('title', 'like', "%$keyword%")
                        ->orWhere('phone_number', 'LIKE', "%$keyword%")
                        ->orWhere('editor_in_chiefs', 'LIKE', "%$keyword%")
                        ->orWhere('ISSN', 'LIKE', "%$keyword%")
                        ->orWhere('email', 'LIKE', "%$keyword%")
                        ->orWhere('website', 'LIKE', "%$keyword%");
                }
            });
        }

        $journals = $q->with(['translations', 'organization', 'organization.translations', 'branch', 'branch.translations', 'department', 'department.translations'])->orderBy('id', 'desc')->paginate($perPage);


        return view('journal.index', compact('journals', 'keyword'))
            ->with('i', (request()->input('page', 1) - 1) * $journals->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function create()
    {
        $journal = new Journal();
        $subjects = BookSubject::getCache(function () {
            return BookSubject::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
//        $authors = Author::getCache(function () {
//            return Author::with('translations')
//                ->active()
//                ->translatedIn(app()->getLocale())
//                ->listsTranslations('title')
//                ->pluck('title', 'id');
//        });
        $authors = [];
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
        $bookTextTypes = BookTextType::getCache(function () {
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
        $extraAuth = null;
        return view('journal.create', compact('journal',  'subjects', 'authors', 'bookTypes', 'bookLanguages', 'bookTexts', 'bookTextTypes', 'bookAccessTypes', 'extraAuth'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(Journal::rules(),
            [
                'title_en.required' => __('The :attribute field is required.'),
                'title_uz.required' => __('The :attribute field is required.'),
                'organization_id.required' => __('The :attribute field is required.'),
                'editor_in_chiefs.required' => __('The :attribute field is required.'),
            ],
            [
                'title_en' => __('Title EN'),
                'title_uz' => __('Title UZ'),
                'organization_id' => __('Organization'),
                'editor_in_chiefs' => __('editor_in_chiefs'),
            ]);
        $journalOld = new Journal();
        $journal = Journal::create(Journal::GetData($request, $journalOld));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('journals.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($language, $id)
    {
        $journal = Journal::find($id);

        return view('journal.show', compact('journal'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function edit($language, $id)
    {
        $journal = Journal::find($id);
        $extraAuth = '';
        if (!empty($journal->editorial_members) && is_array($journal->editorial_members)) {

            $ids = array_map('intval', json_decode($journal->editorial_members, true));

            $authors = Author::whereIn('id', $ids)->get();

            // Faqat title larni olib, vergul bilan birlashtirish
            $extraAuth = $authors->pluck('title')->implode(', ');
        }else{
            $extraAuth = $journal->editorial_members;
        }

        $organizations = Organization::getCache(function () {
            return Organization::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $subjects = BookSubject::getCache(function () {
            return BookSubject::with('translations')
                ->active()
                ->translatedIn(app()->getLocale())
                ->listsTranslations('title')
                ->pluck('title', 'id');
        });
        $authors = [];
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
        $bookTextTypes = BookTextType::getCache(function () {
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

        return view('journal.edit', compact('journal', 'organizations', 'subjects', 'authors', 'bookTypes', 'bookLanguages', 'bookTexts', 'bookTextTypes', 'bookAccessTypes', 'extraAuth'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param Journal $journal
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($language, Request $request, Journal $journal)
    {

        request()->validate(Journal::rules(),
            [
                'title_en.required' => __('The :attribute field is required.'),
                'title_uz.required' => __('The :attribute field is required.'),
                'organization_id.required' => __('The :attribute field is required.'),
                'editor_in_chiefs.required' => __('The :attribute field is required.'),
            ],
            [
                'title_en' => __('Title EN'),
                'title_uz' => __('Title UZ'),
                'organization_id' => __('Organization'),
                'editor_in_chiefs' => __('editor_in_chiefs'),
            ]);

        $journal->update(Journal::GetData($request, $journal));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('journals.index', app()->getLocale());
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
        // $journal = Journal::find($id)->delete();
        $journal = Journal::find($id);
        $journal->isActive = false;
        $journal->save();
        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('journals.index', app()->getLocale());
    }
}
