@extends('layouts.app')

@section('template_title')
    {{ __('Inventory Session') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ __('Inventory Session') }}</h1>
                <p class="breadcrumbs"><span><a
                            href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Inventory Session') }}
                </p>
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

                                    <th>{{__('Code')}}</th>
                                    <th>{{__('Inventory section')}}</th>
                                    <th>{{__('Started At')}}</th>
                                    <th>{{__('Status')}}</th>

                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <form action="{{ route('inventory-sessions.index', app()->getLocale()) }}" method="GET"
                                      accept-charset="UTF-8"
                                      role="search">
                                    <tr>
                                        <td> </td>

                                        <td><div class="form-group">
                                                <input type="text" class="form-control " name="code"
                                                       id="code" value="{{ $code }}"
                                                       placeholder="{{ __('Code') }}"/>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                {!! Form::select('department_id', $departments, $department_id, [
                                                        'class' => 'border  p-2 bg-white',
                                                        'placeholder' => __('Choose'),
                                                    ]) !!}
                                            </div>
                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td >
                                            <div class="input-group">
                                                <a href="{{ route('inventory-sessions.index', app()->getLocale()) }}"
                                                   class="btn btn-sm btn-info">{{ __('Clear') }}</a>
                                                <button type="submit"
                                                        class="btn btn-sm btn-primary float-right">{{ __('Search') }}</button>
                                            </div>
                                        </td>
                                    </tr>
                                </form>
                                @foreach ($inventorySessions as $inventorySession)
                                    <tr>
                                        <td>{{ ++$i }}</td>

                                        <td>{{ $inventorySession->code }}</td>
                                        <td class="px-3 py-2 align-top">
                                            @if($inventorySession->department)
                                                <strong>{{ $inventorySession->department->organization->title }}</strong>
                                                <br>
                                                <span
                                                    class="text-secondary">{{ $inventorySession->department->branch->title }}</span>
                                                <br>

                                                <span class="text-primary">
                                                    <a class="btn btn-sm btn-primary "
                                                       href="{{ route('inventory-sessions.finalize', [app()->getLocale(), $inventorySession->id]) }}"> {{ $inventorySession->department->title }}</a>
                                                    </span>
                                            @endif
                                        </td>

                                        <td>{{ $inventorySession->started_at }}</td>
                                        <td>{{ $inventorySession->status }}</td>

                                        <td>
                                            <a class="btn btn-sm btn-primary "
                                               href="{{ route('inventory-sessions.show', [app()->getLocale(), $inventorySession->id]) }}"> {{ __('Show') }}</a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($inventorySessions->count() > 0)
                            {!! $inventorySessions->appends(Request::all())->links('vendor.pagination.default') !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
