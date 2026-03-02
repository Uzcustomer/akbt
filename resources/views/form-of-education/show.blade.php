@extends('layouts.app')

@section('template_title')
    {{ $formOfEducation->name ?? __('Show') }}
@endsection

@section('content')
<div class="content">
    <div class="breadcrumb-wrapper breadcrumb-contacts">
        <div>
            <h1>{{ __('Form Of Education') }}</h1>
            <p class="breadcrumbs">
                <span><a href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i><a href="{{ url(app()->getLocale() . '/admin/form-of-educations') }}">{{ __('Form Of Education') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i></span> {{ $booksType->title ?? __('Show') }}
            </p>
        </div>
        <div>
        <a href="{{ url()->previous() }}"  class="btn btn-primary" >{{ __('Back') }}</a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="ec-cat-list card card-default">
                <div class="card">
                    <div class="card-body">
                        
                        <div class="form-group">
                            <strong>Code:</strong>
                            {{ $formOfEducation->code }}
                        </div>
                        <div class="form-group">
                            <strong>Isactive:</strong>
                            {{ $formOfEducation->isActive }}
                        </div>
                        <div class="form-group">
                            <strong>Image Path:</strong>
                            {{ $formOfEducation->image_path }}
                        </div>
                        <div class="form-group">
                            <strong>Icon Path:</strong>
                            {{ $formOfEducation->icon_path }}
                        </div>
                        <div class="form-group">
                            <strong>Created By:</strong>
                            {{ $formOfEducation->created_by }}
                        </div>
                        <div class="form-group">
                            <strong>Updated By:</strong>
                            {{ $formOfEducation->updated_by }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
