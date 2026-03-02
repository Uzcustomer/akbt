<?php

namespace App\Http\Controllers;

use App\Models\FormOfEducation;
use Illuminate\Http\Request;

/**
 * Class FormOfEducationController
 * @package App\Http\Controllers
 */
class FormOfEducationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Http\Response|\Illuminate\View\View
     */
    public function index()
    {
        $perPage = 20;
        $formOfEducations = FormOfEducation::with(['translations'])->withCount('users')->orderBy('id', 'desc')->paginate($perPage);

        return view('form-of-education.index', compact('formOfEducations'))
            ->with('i', (request()->input('page', 1) - 1) * $formOfEducations->perPage());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $formOfEducation = new FormOfEducation();
        return view('form-of-education.create', compact('formOfEducation'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        request()->validate(
            FormOfEducation::rules(),
            [
                'title_en.required' =>  __('The :attribute field is required.'),
                'title_uz.required' =>  __('The :attribute field is required.'),
            ],
            [
                'title_en' => __('Title EN'),
                'title_uz' => __('Title UZ'),
            ]
        );
        $formOfEducation = FormOfEducation::create(FormOfEducation::GetData($request));

        toast(__('Created successfully.'), 'success');

        return redirect()->route('form-of-educations.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function show($language, $id)
    {
        $formOfEducation = FormOfEducation::find($id);

        return view('form-of-education.show', compact('formOfEducation'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($language, $id)
    {
        $formOfEducation = FormOfEducation::find($id);

        return view('form-of-education.edit', compact('formOfEducation'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  FormOfEducation $formOfEducation
     * @return \Illuminate\Http\Response
     */
    public function update($language, Request $request, FormOfEducation $formOfEducation)
    {

        request()->validate(
            FormOfEducation::rules(),
            [
                'title_en.required' =>  __('The :attribute field is required.'),
                'title_uz.required' =>  __('The :attribute field is required.'),
            ],
            [
                'title_en' => __('Title EN'),
                'title_uz' => __('Title UZ'),
            ]
        );
        $formOfEducation->update(FormOfEducation::GetData($request));
        toast(__('Updated successfully.'), 'success');

        return redirect()->route('form-of-educations.index', app()->getLocale());
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function destroy($language, $id)
    {
        $formOfEducation = FormOfEducation::find($id)->delete();
        toast(__('Deleted successfully.'), 'info');

        return redirect()->route('form-of-educations.index', app()->getLocale());
    }
}
