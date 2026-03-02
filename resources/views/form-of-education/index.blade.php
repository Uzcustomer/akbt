@extends('layouts.app')

@section('template_title')
    {{ __('Form Of Education') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ __('Form Of Education') }}</h1>
                <p class="breadcrumbs"><span><a
                            href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Form Of Education') }}
                </p>
            </div>
            <div>
                <a href="{{ route('form-of-educations.create', app()->getLocale()) }}"
                   class="btn btn-primary float-right">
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

                                    <th>{{ __('IsActive') }}</th>
                                    <th>{{ __('Title') }}</th>
                                    <th>{{ __('User count') }}</th>


                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($formOfEducations as $formOfEducation)
                                    <tr>
                                        <td>{{ ++$i }}</td>

                                        <td>{!! $formOfEducation->isActive == 1
                                                ? '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>'
                                                : '<span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>' !!}</td>
                                        <td>{{ $formOfEducation->title }}</td>
                                        <td>{{number_format($formOfEducation->users_count, 0, ',', ' ')}} </td>

                                        <td>
                                            <form
                                                action="{{ route('form-of-educations.destroy',[app()->getLocale(), $formOfEducation->id]) }}"
                                                method="POST">
                                                <a class="btn btn-sm btn-primary "
                                                   href="{{ route('form-of-educations.show', [app()->getLocale(), $formOfEducation->id]) }}"> {{ __('Show') }}</a>
                                                <a class="btn btn-sm btn-success"
                                                   href="{{ route('form-of-educations.edit', [app()->getLocale(), $formOfEducation->id]) }}"> {{ __('Edit') }}</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">{{ __('Delete') }}</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($formOfEducations->count() > 0)
                            {!! $formOfEducations->appends(Request::all())->links('vendor.pagination.default') !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
