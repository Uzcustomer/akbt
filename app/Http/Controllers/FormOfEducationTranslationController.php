<?php

namespace App\Http\Controllers;

use App\Models\FormOfEducationTranslation;
use Illuminate\Http\Request;

/**
 * Class FormOfEducationTranslationController
 * @package App\Http\Controllers
 */
class FormOfEducationTranslationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $perPage = 20;
        $formOfEducationTranslations = FormOfEducationTranslation::orderBy('id', 'desc')->paginate($perPage);

        return view('form-of-education-translation.index', compact('formOfEducationTranslations'))
            ->with('i', (request()->input('page', 1) - 1) * $formOfEducationTranslations->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $formOfEducationTranslation = new FormOfEducationTranslation();
        return view('form-of-education-translation.create', compact('formOfEducationTranslation'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(FormOfEducationTranslation::rules());

        $formOfEducationTranslation = FormOfEducationTranslation::create(FormOfEducationTranslation::GetData($request));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('form-of-education-translations.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($language, $id)
    {
        $formOfEducationTranslation = FormOfEducationTranslation::find($id);

        return view('form-of-education-translation.show', compact('formOfEducationTranslation'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($language, $id)
    {
        $formOfEducationTranslation = FormOfEducationTranslation::find($id);

        return view('form-of-education-translation.edit', compact('formOfEducationTranslation'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  FormOfEducationTranslation $formOfEducationTranslation
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, FormOfEducationTranslation $formOfEducationTranslation)
    {

        request()->validate(FormOfEducationTranslation::rules());

        $formOfEducationTranslation->update(FormOfEducationTranslation::GetData($request));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('form-of-education-translations.index', app()->getLocale());
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
        $formOfEducationTranslation = FormOfEducationTranslation::find($id)->delete();
        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('form-of-education-translations.index', app()->getLocale());
    }
}
