@extends('layouts.app')

@section('template_title')
    {{ $import->name ?? __('Show') }}
@endsection

@section('content')
<div class="content">
    <div class="breadcrumb-wrapper breadcrumb-contacts">
        <div>
            <h1>{{ __('Import') }}</h1>
            <p class="breadcrumbs">
                <span><a href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i><a href="{{ url(app()->getLocale() . '/admin/imports') }}">{{ __('Import') }}</a></span>
                <span><i class="mdi mdi-chevron-right"></i></span> {{ $booksType->title ?? __('Show') }}
            </p>
        </div>
        <div>
        <a href="{{  url()->previous() }}"  class="btn btn-primary" >{{ __('Back') }}</a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="ec-cat-list card card-default">
                <div class="card">
                    <div class="card-body">

                        <div class="form-group">
                            <strong>{{__('Dc Title')}}:</strong>
                            {{ $import->title }}
                        </div>
                        <div class="form-group">
                            <strong>{{__('Dc Authors')}}:</strong>
                            @if(json_decode($import->authors) != null && count(json_decode($import->authors))>0 )
                                @foreach(json_decode($import->authors) as $auth)
                                    {{$auth}} &nbsp;
                                @endforeach
                            @endif
                        </div>
                        <div class="form-group">
                            <strong>UDK:</strong>
                            {{ $import->UDK }}
                        </div>
                        <div class="form-group">
                            <strong>BBK:</strong>
                            {{ $import->BBK }}
                        </div>
                        <div class="form-group">
                            <strong>{{__('Dc Publisher')}}:</strong>
                            {{ $import->publisher }}
                        </div>
                        <div class="form-group">
                            <strong>{{__('Dc Published City')}}:</strong>
                            {{ $import->published_city }}
                        </div>
                        <div class="form-group">
                            <strong>{{__('Dc Date')}}:</strong>
                            {{ $import->published_year }}
                        </div>
                        <div class="form-group">
                            <strong>{{__('ISBN')}}:</strong>
                            {{ $import->ISBN }}
                        </div>
                        <div class="form-group">
                            <strong>{{__('Dc Description')}}:</strong>
                            {{ $import->description }}
                        </div>
{{--                        <div class="form-group">--}}
{{--                            <strong>Published Date:</strong>--}}
{{--                            {{ $import->published_date }}--}}
{{--                        </div>--}}
                        <div class="form-group">
                            <strong>{{__("Author's mark")}}:</strong>
                            {{ $import->authors_mark }}
                        </div>
{{--                        <div class="form-group">--}}
{{--                            <strong>From What System:</strong>--}}
{{--                            {{ $import->from_what_system }}--}}
{{--                        </div>--}}
                        <div class="form-group">
                            <strong>{{__('Betlar Soni')}}:</strong>
                            {{ $import->betlar_soni }}
                        </div>
                        <div class="form-group">
                            <strong>{{__('Price')}}:</strong>
                            {{ $import->price }}
                        </div>
                        <div class="form-group">
                            <strong>{{ __('IsActive') }}:</strong>
                            @if ($import->status == 0)
                                <span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>
                            @elseif($import->status == 1)
                                <span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>
                            @elseif($import->status == 2)
                                {{__("Imported")}}
                            @endif
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
