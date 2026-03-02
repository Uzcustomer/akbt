@extends('layouts.app')

@section('template_title')
    {{ __('Statdebtors') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ __('Statdebtors') }}</h1>
                <p class="breadcrumbs">
                    <span><a href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Statdebtors') }}
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="ec-vendor-list card card-default">
                    <div class="card-header">
                        <form action="{{ route('admin.statdebtors', app()->getLocale()) }}" method="GET"
                              accept-charset="UTF-8" role="search" style="width: 100%;">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="input-group input-daterange">
                                        <input type="date" class="form-control" name="from" value="{{ $from }}">
                                        <div class="input-group-addon" style="margin: auto 11px;">{{ __('From') }}</div>
                                        <input type="date" class="form-control" name="to" value="{{ $to }}">
                                        <div class="input-group-addon" style="margin: auto 11px;">{{ __('To') }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit" class="btn btn-sm btn-primary float-left">{{ __('Search') }}</button>
                                <a href="{{ route('admin.statdebtors', app()->getLocale()) }}" class="btn btn-sm btn-info">
                                    {{ __('Clear') }}
                                </a>
                            </div>
                        </form>
                    </div>

                    <div class="card-body">
                        @if ($counts && $counts->count() > 0)
                            <div class="form-group">
                                <strong><span class='btn btn-sm btn-primary'>{{ __('GIVEN') }}</span>:</strong>
                                {{ $counts[\App\Models\Debtor::$GIVEN] ?? 0 }}
                            </div>
                            <div class="form-group">
                                <strong><span class='btn btn-sm btn-primary'>{{ __('TAKEN') }}</span>:</strong>
                                {{ $counts[\App\Models\Debtor::$TAKEN] ?? 0 }}
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>No</th>
                                    <th>{{ __('Reader') }}</th>
                                    <th>{{ __('GIVEN') }}</th>
                                    <th>{{ __('TAKEN') }}</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($readerRows as $index => $row)
                                    @php
                                        $reader = $readers[$row->reader_id] ?? null;
                                    @endphp
                                    <tr>
                                        <td>{{ ($readerRows->currentPage() - 1) * $readerRows->perPage() + $loop->iteration }}</td>

                                        <td>
                                            @if ($reader)
                                                <a href="{{ route('users.show', [app()->getLocale(), $reader->id]) }}">
                                                    {!! $reader->name !!}
                                                </a>
                                                <br>
                                                {{ __('Email') }}: <a href="mailto:{{ $reader->email }}">{{ $reader->email }}</a>
                                                <br>
                                                {{ __('Phone Number') }}:
                                                <a href="tel:{{ $reader->profile->phone_number ?? '' }}">{{ $reader->profile->phone_number ?? '' }}</a>
                                                <br>

                                                @if ($reader->inventar_number)
                                                    <div class="text-left">
                                                        @if (env('USER_BAR_CODE_TYPE') == 'QRCODE')
                                                            {!! QrCode::size(100)->generate($reader->inventar_number) !!}
                                                        @else
                                                            @php
                                                                $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                                                echo $generator->getBarcode($reader->inventar_number, $generator::TYPE_CODE_128, 2.30);
                                                            @endphp
                                                        @endif
                                                        <br>
                                                        {{ $reader->inventar_number }}
                                                    </div>
                                                @endif
                                            @else
                                                {{ __('Unknown reader (ID: :id)', ['id' => $row->reader_id]) }}
                                            @endif
                                        </td>

                                        <td>{{ $row->given ?? 0 }}</td>
                                        <td>{{ $row->taken ?? 0 }}</td>

                                        <td>
                                            <a class="btn btn-sm btn-primary"
                                               href="{{ route('statdebtors.show', [app()->getLocale(), $row->reader_id, 'from' => $from, 'to' => $to]) }}">
                                                {{ __('Show') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($readerRows->total() > 0)
                            {!! $readerRows->appends(request()->query())->links('vendor.pagination.default') !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
