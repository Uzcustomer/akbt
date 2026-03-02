@extends('layouts.app')

@section('template_title')
    {{ $resource->name ?? __('Show') }}
@endsection

@section('content')
<div class="content">
    <div class="breadcrumb-wrapper breadcrumb-contacts">
        <div>
            <h1>{{ __('Resource') }}</h1>
            <p class="breadcrumbs">
                <span><a href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i><a href="{{ url(app()->getLocale() . '/admin/resources') }}">{{ __('Resource') }}</a></span>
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
                            <b> {{ __('Book Author') }}:</b>
                            {{ $resource->authors }}
                            <br>
                            <b>{{ __('Book Title') }}:</b> {{ $resource->title }}
                            <br>
{{--                            <b>{{ __('Publisher') }}:</b>--}}
{{--                            {!! $resource->publisher_id ? $resource->publisher->title : '' !!}--}}
{{--                            <br>--}}

                            <b>{{ __('Published City or Country') }}:</b>
                            {{ $resource->published_city }} <br>
                            <b>{{ __('Published Year') }}:</b>
                            {{ $resource->published_year }} <br>
                            <b>{{ __('KSU') }}:</b>
                            {{ $resource->ksu }} <br>

                        </div>

                        <div class="form-group">
                            <strong>{{ __('Book Type') }}:</strong>
                            {!! $resource->type_id ? $resource->genType->title : '' !!}
                        </div>
                        <div class="form-group">
                            <strong>{{ __('Published Year') }}:</strong>
                            {{ $resource->published_year }}
                        </div>
                        <div class="form-group">
                            <strong>{{ __('Published City') }}:</strong>
                            {{ $resource->published_city }}
                        </div>
                        <div class="form-group">
                            <strong>{{ __('Copies') }}:</strong>
                            {{ $resource->copies }}
                        </div>
                        <div class="form-group">
                            <strong>{{ __('Price') }}:</strong>
                            {{ $resource->price }}
                        </div>
                        <div class="form-group">
                            <strong>{{__('Status')}}:</strong>
                            @if ($resource->status == 0)
                                <span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>
                            @elseif($resource->status == 1)
                                <span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>
                            @elseif($resource->status == 2)
                                {{__("Imported")}}
                            @endif
                        </div>

                        <div class="form-group">
                            <strong>{{ __('Created At') }}:</strong>
                            {{ $resource->created_at }}
                        </div>
                        <div class="form-group">
                            <strong>{{ __('Updated At') }}:</strong>
                            {{ $resource->updated_at }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
