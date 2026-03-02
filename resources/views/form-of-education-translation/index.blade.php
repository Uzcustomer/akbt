@extends('layouts.app')

@section('template_title')
    {{ __('Form Of Education Translation') }}
@endsection

@section('content')
<div class="content">
    <div class="breadcrumb-wrapper breadcrumb-contacts">
        <div>
            <h1>{{ __('Form Of Education Translation') }}</h1>
            <p class="breadcrumbs"><span><a
                        href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Form Of Education Translation') }}
            </p>
        </div>
        <div>
            <a href="{{ route('form-of-education-translations.create', app()->getLocale()) }}" class="btn btn-primary float-right">
                {{ __('Create') }}  
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="ec-vendor-list card card-default">
                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-striped table-hover">
                            <thead class="thead">
                                <tr>
                                    <th>No</th>
                                    
										<th>Locale</th>
										<th>Form Of Education Id</th>
										<th>Title</th>
										<th>Slug</th>


                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach ($formOfEducationTranslations as $formOfEducationTranslation)
                                    <tr>
                                        <td>{{ ++$i }}</td>
                                        
											<td>{{ $formOfEducationTranslation->locale }}</td>
											<td>{{ $formOfEducationTranslation->form_of_education_id }}</td>
											<td>{{ $formOfEducationTranslation->title }}</td>
											<td>{{ $formOfEducationTranslation->slug }}</td>

                                        <td>
                                            <form action="{{ route('form-of-education-translations.destroy',[app()->getLocale(), $formOfEducationTranslation->id]) }}" method="POST">
                                                <a class="btn btn-sm btn-primary " href="{{ route('form-of-education-translations.show', [app()->getLocale(), $formOfEducationTranslation->id]) }}"> {{ __('Show') }}</a>
                                                <a class="btn btn-sm btn-success" href="{{ route('form-of-education-translations.edit', [app()->getLocale(), $formOfEducationTranslation->id]) }}"> {{ __('Edit') }}</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach                                    
                            </tbody>
                        </table>
                    </div>
                    @if ($formOfEducationTranslations->count() > 0)
                        {!! $formOfEducationTranslations->appends(Request::all())->links('vendor.pagination.default') !!}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
