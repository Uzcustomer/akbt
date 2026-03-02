<?php

namespace App\Http\Controllers;

use App\Models\MagazineIssue;
use App\Models\ResourceType;
use App\Models\ScientificPublication;
use Illuminate\Http\Request;

/**
 * Class GazetaArticlesController
 * @package App\Http\Controllers
 */
class GazetaArticlesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index($language, Request $request)
    {
        $perPage = 20;
        $keyword = trim($request->get('keyword'));
        $q = ScientificPublication::query();
        if ($keyword != null) {
            $q->whereHas('translations', function ($query) use ($keyword) {
                if ($keyword) {
                    $query->where('title', 'like', "%$keyword%")
                        ->orWhere('keywords', 'LIKE', "%$keyword%")
                        ->orWhere('place_protection', 'LIKE', "%$keyword%")
                        ->orWhere('content', 'LIKE', "%$keyword%")
                        ->orWhere('description', 'LIKE', "%$keyword%");
                }
            });
        }
        $scientificPublications = $q->with(['resTypeLang', 'resTypeLang.translations', 'resField', 'resField.translations', 'resType', 'resType.translations'])->where('key', '=', 'gazeta-article')->with('translations')->orderBy('id', 'desc')->paginate($perPage);


        return view('gazeta-articles.index', compact('scientificPublications', 'keyword'))
            ->with('i', (request()->input('page', 1) - 1) * $scientificPublications->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $scientificPublication = new ScientificPublication();
        $resourceFields = ResourceType::with('translations')->orderBy('id', 'desc')->field()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');
        $resourceLanguages = ResourceType::with('translations')->orderBy('id', 'desc')->language()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');
        $resourceTypes = ResourceType::with('translations')->orderBy('id', 'desc')->type()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');

        return view('gazeta-articles.create', compact('scientificPublication', 'resourceFields', 'resourceLanguages', 'resourceTypes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $rules = [
            'publication_year' => 'required',
        ];
        foreach (config('app.locales') as $k => $locale) {
            $rules['title_' . $k] = 'required';
        }


        request()->validate($rules,
            [
                'title_uz.required' => __('The :attribute field is required.'),
                'publication_year.required' => __('The :attribute field is required.'),
            ],
            [
                'publication_year' => __('Published Year'),
                'title_uz' => __('Title UZ'),
            ]);
        $scientificPublication = new ScientificPublication();
        $scientificPublications = ScientificPublication::create(ScientificPublication::GetData($request, $scientificPublication));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('gazeta-articles.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function show($language, $id)
    {
        $scientificPublication = ScientificPublication::find($id);
        return view('gazeta-articles.show', compact('scientificPublication'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($language, $id)
    {
        $scientificPublication = ScientificPublication::find($id);
        $resourceFields = ResourceType::with('translations')->orderBy('id', 'desc')->field()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');
        $resourceLanguages = ResourceType::with('translations')->orderBy('id', 'desc')->language()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');
        $resourceTypes = ResourceType::with('translations')->orderBy('id', 'desc')->type()->translatedIn(app()->getLocale())->listsTranslations('title')->pluck('title', 'id');

        return view('gazeta-articles.edit', compact('scientificPublication', 'resourceFields', 'resourceLanguages', 'resourceTypes'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param ScientificPublication $gazetaArticles
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, ScientificPublication $gazetaArticle)
    {

        $rules = [
            'title_uz' => 'required',
            'publication_year' => 'required',
        ];
        foreach (config('app.locales') as $k => $locale) {
            $rules['title_' . $k] = 'required';
        }

        request()->validate($rules,
            [
                'title_uz.required' => __('The :attribute field is required.'),
                'publication_year.required' => __('The :attribute field is required.'),
            ],
            [
                'publication_year' => __('Published Year'),
                'title_uz' => __('Title UZ'),
            ]);
        $gazetaArticle->update(ScientificPublication::GetData($request, $gazetaArticle));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('gazeta-articles.index', app()->getLocale());
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
//        $scientificPublication = ScientificPublication::find($id)->delete();
        $scientificPublication = ScientificPublication::find($id);
        $scientificPublication->isActive = false;
        $scientificPublication->save();

        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('gazeta-articles.index', app()->getLocale());
    }
}
