@extends('layouts.app')

@section('template_title')
    {{ __('Roles') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ __('Employee statistics') }}</h1>
                <p class="breadcrumbs">
                    <span><a href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Employee statistics') }}
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="ec-vendor-list card card-default">
                    <div class="card-header">
                        <form action="{{ route('admin.employeestat', app()->getLocale()) }}" method="GET"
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

                            <div class="card-footer">
                                <button type="submit"
                                        class="btn btn-sm btn-primary float-left">{{ __('Search') }}</button>

                                <a href="{{ route('admin.employeestat', app()->getLocale()) }}"
                                   class="btn btn-sm btn-info ">{{ __('Clear') }}</a>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col">
                                <br>
                                {!! __('Number of records is :attribute', ['attribute' => number_format($usersStats->total(), 0, ',', ' ')]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead-light">
                                <tr>
                                    <th>{{ __('Code') }}</th>
                                    <th>{{ __('Name') }}</th>
                                    <th>{{ __('Statistics on inclusion of books in the database') }}</th>
                                    <th>{{ __('Receiving and issuing books') }}</th>
                                    <th>{{ __('Add users to the program') }}</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($usersStats as $user)
                                    <tr>
                                        <td>
                                            <a href="{{ route('users.show', [app()->getLocale(), $user->id]) }}" target="_blank">
                                                {{ $user->id }}
                                            </a>
                                        </td>

                                        <td>
                                            <a href="{{ route('users.show', [app()->getLocale(), $user->id]) }}" target="_blank">
                                                {{ $user->name }} <br>
                                                {{ $user->email }} <br>

                                                @if ($user->inventar_number)
                                                    @if (env('USER_BAR_CODE_TYPE')=='QRCODE')
                                                        {!! QrCode::size(100)->generate($user->inventar_number) !!}
                                                    @else
                                                        @php
                                                            $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                                            echo $generator->getBarcode(
                                                                $user->inventar_number,
                                                                $generator::TYPE_CODE_128,
                                                                2.30
                                                            );
                                                        @endphp
                                                    @endif

                                                    <br>{{ $user->inventar_number }}
                                                @endif
                                            </a>
                                        </td>

                                        <td>
                                            {{ __('Bibliographic record') }}:
                                            <b>{{ $user->bibliographicRecords_count ?? 0 }}</b><br>

                                            {{ __('Those attached to the branch') }}:
                                            <b>{{ $user->branchAttachments_count ?? 0 }}</b><br>

                                            {{ __('In copy') }}:
                                            <b>{{ $user->copyCounts_count ?? 0 }}</b>
                                        </td>

                                        <td>
                                            {{ __('Issue of books') }}:
                                            <b>{{ $user->issuedBooks_count ?? 0 }}</b><br>

                                            {{ __('Number of books count') }}:
                                            <b>{{ $user->returnedBooks_count ?? 0 }}</b>
                                        </td>

                                        <td>
                                            <b>{{ $user->createdUsers_count ?? 0 }}</b>
                                        </td>

                                        <td></td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination links --}}
                        <div class="mt-3">

                            {!! $usersStats->appends(Request::all())->links('vendor.pagination.default') !!}

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
