<?php

namespace App\Http\Controllers;

use App\Models\ResourceType;
use App\Models\ScientificPublication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResAbstractController extends Controller
{
    public function __construct()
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
                ->where('code', 'abstract')
                ->with('translations')
                ->translatedIn(app()->getLocale())
                ->orderByDesc('id')
                ->listsTranslations('title')
                ->pluck('title', 'id'),
        ];
    }

    private function validateRequest(Request $request, $ignoreId = null)
    {
        return $request->validate([
            'title_uz' => 'required',
            'barcode' => [
                'required',
                Rule::unique('scientific_publications', 'barcode')
                    ->where('key', 'abstract')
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

    public function index($language, Request $request)
    {
        $perPage = 20;
        $filters = $request->only(['keyword', 'res_lang_id', 'res_type_id', 'res_field_id']);

        $query = ScientificPublication::query()
            ->where('key', 'abstract')
            ->with(['translations', 'resTypeLang', 'resType.translations', 'resField']);

        if ($filters['res_lang_id'] ?? false) {
            $query->where('res_lang_id', $filters['res_lang_id']);
        }

        if ($filters['res_type_id'] ?? false) {
            $query->where('res_type_id', $filters['res_type_id']);
        }

        if ($filters['res_field_id'] ?? false) {
            $query->where('res_field_id', $filters['res_field_id']);
        }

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

        // eski blade’lar uchun eski nomlarda ham o‘zgaruvchilar beramiz
        $keyword      = $filters['keyword']     ?? null;
        $res_lang_id  = $filters['res_lang_id'] ?? null;
        $res_type_id  = $filters['res_type_id'] ?? null;
        $res_field_id = $filters['res_field_id']?? null;

        $dropdowns = $this->getResourceDropdowns();

        return view('res-abstract.index', array_merge(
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

    public function create()
    {
        $scientificPublication = new ScientificPublication();
        $dropdowns = $this->getResourceDropdowns();

        return view('res-abstract.create', array_merge(
            compact('scientificPublication'),
            $dropdowns
        ));
    }

    public function store(Request $request)
    {
        $this->validateRequest($request);

        ScientificPublication::create(
            ScientificPublication::GetData($request, new ScientificPublication())
        );

        toast(__('Created successfully.'), 'success');
        return redirect()->route('res-abstracts.index', app()->getLocale());
    }

    public function show($language, $id)
    {
        $scientificPublication = ScientificPublication::findOrFail($id);
        return view('res-abstract.show', compact('scientificPublication'));
    }

    public function edit($language, $id)
    {
        $scientificPublication = ScientificPublication::findOrFail($id);
        $dropdowns = $this->getResourceDropdowns();

        return view('res-abstract.edit', array_merge(
            compact('scientificPublication'),
            $dropdowns
        ));
    }

    public function update($language, Request $request, ScientificPublication $resAbstract)
    {
        $this->validateRequest($request, $resAbstract->id);

        $resAbstract->update(
            ScientificPublication::GetData($request, $resAbstract)
        );

        toast(__('Updated successfully.'), 'success');
        return redirect()->route('res-abstracts.index', app()->getLocale());
    }

    public function destroy($language, $id)
    {
        ScientificPublication::findOrFail($id)->delete();
        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('res-abstracts.index', app()->getLocale());
    }
}
