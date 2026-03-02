@extends('layouts.app')

@section('template_title')
    {{ __('Resource') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ __('Resource') }}</h1>
                <p class="breadcrumbs"><span><a
                            href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Resource') }}
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="ec-vendor-list card card-default">
                    <div class="card-header">
                        <form action="{{ route('resources.index', app()->getLocale()) }}" method="GET"
                              accept-charset="UTF-8" role="search" style="width: 100%;">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="input-group input-daterange">
                                        <input type="date" class="form-control" name="from"
                                               value="{{ $from }}">
                                        <div class="input-group-addon" style="margin: auto 11px;">{{ __('From') }}</div>
                                        <input type="date" class="form-control" name="to"
                                               value="{{ $to }}">
                                        <div class="input-group-addon" style="margin: auto 11px;">{{ __('To') }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <input type="text" class="form-control" name="keyword"
                                           placeholder="{{ __('Keyword') }}..." value="{{ $keyword }}">
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <select class="form-select" id="status" name="status">

                                            <option value='99' @if ($status==99)
                                                selected
                                                @endif

                                            >
                                                {{ __('Please select') }}</option>
                                            <option value='0' @if ($status==0)
                                                selected
                                                @endif

                                            >
                                                {{ __('Passive') }}</option>
                                            <option value='1'
                                                    @if ($status==1)
                                                        selected
                                                @endif

                                            >
                                                {{ __('Active') }}</option>

                                            <option value='2'
                                                    @if ($status==2)
                                                        selected
                                                @endif
                                            >
                                                {{ __('Imported') }}</option>


                                        </select>
                                        @error('status')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer">
                                <button type="submit"
                                        class="btn btn-sm btn-primary float-left">{{ __('Search') }}</button>

                                <a href="{{ route('resources.index', app()->getLocale()) }}"
                                   class="btn btn-sm btn-info ">{{ __('Clear') }}</a>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col">
                                <br>
                                {!! __('Number of records is :attribute', ['attribute' => number_format($resources->total(), 0, ',', ' ')]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>No</th>
                                    <th>{{ __('Book Title') }} </th>
                                    <th>{{ __('Book Type') }}</th>
                                    <th>{{ __('Published Year') }}</th>
                                    <th>{{ __('Published City') }}</th>
                                    <th>{{ __('Copies') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th>{{__('Status')}}</th>
                                    <th>{{ __('Created At') }}</th>



                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($resources as $resource)
                                    <tr>
                                        <td>{{ ++$i }}</td>

                                        <td>
                                            <b> {{ __('Book Author') }}:</b>
                                            {{ $resource->authors }}
                                            <br>
                                            <b>{{ __('Book Title') }}:</b> {{ $resource->title }}
                                            <br>
{{--                                            <b>{{ __('Publisher') }}:</b>--}}
{{--                                            {!! $resource->publisher_id ? $resource->publisher->title : '' !!}--}}
{{--                                            <br>--}}

                                            <b>{{ __('Published City or Country') }}:</b>
                                            {{ $resource->published_city }} <br>
                                            <b>{{ __('Published Year') }}:</b>
                                            {{ $resource->published_year }} <br>

                                            <b>{{ __('KSU') }}:</b>
                                            {{ $resource->ksu }} <br>


                                        </td>
                                        <td> {!! $resource->type_id ? $resource->genType->title : '' !!} </td>

                                        <td>{{ $resource->published_year }}</td>
                                        <td>{{ $resource->published_city }}</td>
                                        <td>{{ $resource->copies }}</td>
                                        <td>{{ $resource->price }}</td>
                                        <td>

                                            @if ($resource->status == 0)
                                                <span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>
                                            @elseif($resource->status == 1)
                                                <span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>
                                            @elseif($resource->status == 2)
                                                {{__("Imported")}}
                                            @endif
                                        </td>
                                        <td>{{ $resource->created_at }}</td>


                                        <td>
                                                <a class="btn btn-sm btn-primary "
                                                   href="{{ route('resources.show', [app()->getLocale(), $resource->id]) }}"> {{ __('Show') }}</a>
                                                <a class="btn btn-sm btn-success"
                                                   href="{{ route('resources.edit', [app()->getLocale(), $resource->id]) }}"> {{ __('Add to catalogue') }}</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($resources->count() > 0)
                            {!! $resources->appends(Request::all())->links('vendor.pagination.default') !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
