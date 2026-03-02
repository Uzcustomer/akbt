<?php

namespace App\Http\Controllers;

use App\Models\ResourceType;
use App\Models\ScientificPublication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Class ResDissertationsController
 * @package App\Http\Controllers
 */
class ResDissertationsController extends Controller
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
    private function getResourceDropdowns()
    {
        return [
            'resourceFields' => ResourceType::field()
                ->with('translations')
                ->translatedIn(app()->getLocale())
                ->orderByDesc('id')
                ->listsTranslations('title')
                ->pluck('title', 'id'),

            'resourceLanguages' => ResourceType::language()
                ->with('translations')
                ->translatedIn(app()->getLocale())
                ->orderByDesc('id')
                ->listsTranslations('title')
                ->pluck('title', 'id'),

            'resourceTypes' => ResourceType::type()
                ->where('code', 'dissertation')
                ->with('translations')
                ->translatedIn(app()->getLocale())
                ->orderByDesc('id')
                ->listsTranslations('title')
                ->pluck('title', 'id'),
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index($language, Request $request)
    {
        $perPage = 20;
        $filters = $request->only(['keyword', 'res_lang_id', 'res_type_id', 'res_field_id']);

        $query = ScientificPublication::query()
            ->where('key', 'dissertation')
            ->with(['translations', 'resTypeLang', 'resType.translations', 'resField']);

        if ($filters['res_lang_id'] ?? false) $query->where('res_lang_id', $filters['res_lang_id']);
        if ($filters['res_type_id'] ?? false) $query->where('res_type_id', $filters['res_type_id']);
        if ($filters['res_field_id'] ?? false) $query->where('res_field_id', $filters['res_field_id']);

        if (!empty($filters['keyword'])) {
            $keyword = $filters['keyword'];
            $query->whereHas('scientificPublicationTranslations', function ($sub) use ($keyword) {
                $sub->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%$keyword%")
                        ->orWhere('authors', 'like', "%$keyword%")
                        ->orWhere('publication_year', $keyword)
                        ->orWhere('barcode', $keyword)
                        ->orWhere('inventar_number', $keyword)
                        ->orWhere('keywords', 'like', "%$keyword%");
                });
            });
        }

        $scientificPublications = $query->orderByDesc('id')->paginate($perPage);

        // 🔧 Blade eski o‘zgaruvchilarini saqlab qolamiz:
        $keyword      = $filters['keyword']     ?? null;
        $res_lang_id  = $filters['res_lang_id'] ?? null;
        $res_type_id  = $filters['res_type_id'] ?? null;
        $res_field_id = $filters['res_field_id']?? null;

        $dropdowns = $this->getResourceDropdowns();

        return view('res-dissertation.index', array_merge(
            compact(
                'scientificPublications',
                'keyword',
                'res_lang_id',
                'res_type_id',
                'res_field_id',
                'filters'
            ),
            $dropdowns
        ))->with('i', (request()->input('page', 1) - 1) * $scientificPublications->perPage());
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function create()
    {
        $scientificPublication = new ScientificPublication();
        $dropdowns = $this->getResourceDropdowns();
        return view('res-dissertation.create', array_merge(
            compact('scientificPublication'),
            $dropdowns
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validateRequest($request);

        ScientificPublication::create(
            ScientificPublication::GetData($request, new ScientificPublication())
        );

        toast(__('Created successfully.'), 'success');

        return redirect()->route('res-dissertations.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($language, $id)
    {
        $scientificPublication = ScientificPublication::find($id);

        return view('res-dissertation.show', compact('scientificPublication'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function edit($language, $id)
    {
        $scientificPublication = ScientificPublication::find($id);
        $dropdowns = $this->getResourceDropdowns();

        return view('res-dissertation.edit', array_merge(
            compact('scientificPublication'),
            $dropdowns
        ));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param ScientificPublication $scientificPublication
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, ScientificPublication $resDissertation)
    {
        $this->validateRequest($request, $resDissertation->id);

        $resDissertation->update(
            ScientificPublication::GetData($request, $resDissertation)
        );

        toast(__('Updated successfully.'), 'success');

        return redirect()->route('res-dissertations.index', app()->getLocale());
    }


    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
        $scientificPublication = ScientificPublication::find($id)->delete();
        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('res-dissertations.index', app()->getLocale());
    }

    private function validateRequest(Request $request, $ignoreId = null)
    {
        return $request->validate([
            'title_uz' => 'required',
            'barcode' => [
                'required',
                Rule::unique('scientific_publications', 'barcode')
                    ->where('key', 'dissertation')
                    ->ignore($ignoreId),
            ],
            'publication_year' => 'required',
        ], [
            'title_uz.required' => __('The :attribute field is required.'),
            'barcode.required' => __('The :attribute field is required.'),
            'barcode.unique' => __('The :attribute has already been taken.'),
            'publication_year.required' => __('The :attribute field is required.'),
        ], [
            'title_uz' => __('Title UZ'),
            'barcode' => __('Barcode'),
            'publication_year' => __('Published Year'),
        ]);
    }

}
