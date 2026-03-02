@extends('layouts.app')

@section('template_title')
    {{ __('Debtors') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ __('Debtors') }}</h1>
                <p class="breadcrumbs"><span><a
                            href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span>{{ __('Debtor') }}
                </p>
            </div>
            <div>
            </div>
        </div>
        {{-- <livewire:admin.qarzdorlar.ruyhat /> --}}
{{--        <div class="row">--}}
{{--            <div class="col-12">--}}


{{--                <div style="width: 80%; max-width: 700px; margin: auto;">--}}
{{--                    {!! $chart->container() !!}--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
        <div class="row">
            <div class="col-12">
                <div class="ec-vendor-list card card-default">
                    <div class="card-header">
                        <form action="{{ route('debtors.index', app()->getLocale()) }}" method="GET"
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

                                <div class="col-md-12">
                                    {{--                                    <input type="hidden" name="status" value="{{$status}}">--}}
                                    <input type="text" class="form-control" name="keyword"
                                           placeholder="{{ __('Keyword') }}..." value="{{ $keyword }}">
                                    <hr>
                                    <input type="text" class="form-control" name="title"
                                           placeholder="{{ __('Dc Title') }}" value="{{ $title }}">

                                    <input type="text" class="form-control" name="barcode"
                                           placeholder="{{ __('Book barcode') }}" value="{{ $barcode }}">


                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    @if ($departments->count() > 0)
                                        <div class="form-group">
                                            {!! Form::select('department_id', $departments, $department_id, [
                                                'class' => 'border  p-2 bg-white',
                                                'placeholder' => __('Department'),
                                            ]) !!}
                                        </div>
                                    @endif
                                </div>

                                <div class="col-md-3">
                                    @if ($faculties->count() > 0)
                                        <div class="form-group">
                                            {!! Form::select('faculty_id', $faculties, $faculty_id, [
                                                'class' => 'border  p-2 bg-white',
                                                'placeholder' => __('Faculty'),
                                            ]) !!}
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <select class="border  p-2 bg-white" id="status" name="status">
                                            <option value='all'
                                                    @if ($status=='all') selected @endif>{{ __('All') }}</option>
                                            {{--                                            <option value='0' @if ($status==0) selected @endif>{{ __('DELETED') }}</option>--}}
                                            <option value='1' @if ($status==1) selected @endif>{{ __('GIVEN') }}
                                                - {{ __('Debtors') }}</option>
                                            <option value='2' @if ($status==2) selected @endif>{{ __('TAKEN') }}</option>
                                            <option value='3' @if ($status==3) selected @endif>{{ __('Total Overdue') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <button type="submit"
                                        class="btn btn-sm btn-primary float-left">{{ __('Search') }}</button>

                                <a href="{{ route('debtors.index', app()->getLocale()) }}"
                                   class="btn btn-sm btn-info ">{{ __('Clear') }}</a>
                                <a href="{{ route('debtors.export', [app()->getLocale(), 'keyword'=>$keyword, 'status'=>$status, 'barcode'=>$barcode, 'title'=>$title, 'department_id' => $department_id, 'faculty_id' =>$faculty_id, 'from' => $from, 'to' => $to]) }}"
                                   class="btn btn-sm btn-success float-right">
                                    {{ __('Export to Excel') }}
                                </a>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col">
                                <br>
                                <p class="mb-1">
                                    {!! __('Number of people who received books is :attribute', ['attribute' => number_format($debtors->total(), 0, ',', ' ')]) !!}
                                </p>
                                <p class="mb-2 text-muted">{{ __('Books debtors statistics') }}</p>

                                <ul class="list-inline mb-0">
                                    <li class="list-inline-item text-danger font-weight-bold mr-3">
                                        {{ __('Total Deleted') }}: {{ number_format($totalAll['total_deleted'], 0, ',', ' ') }}
                                    </li>
                                    <li class="list-inline-item text-primary font-weight-bold mr-3">
                                        {{ __('Total Given') }}: {{ number_format($totalAll['total_given'], 0, ',', ' ') }}
                                    </li>
                                    <li class="list-inline-item text-success font-weight-bold mr-3">
                                        {{ __('Total Taken') }}: {{ number_format($totalAll['total_taken'], 0, ',', ' ')}}
                                    </li>
                                    <li class="list-inline-item text-warning font-weight-bold mr-3">
                                        {{ __('Total Overdue') }}: {{ number_format($totalAll['total_overdue'], 0, ',', ' ') }}
                                    </li>
                                    <li class="list-inline-item text-info font-weight-bold">
                                        {{ __('Total All') }}: {{ number_format($totalAll['total_all'], 0, ',', ' ') }}
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                <tr>
                                    <th>No</th>
                                    <th>{{ __('Reader') }}</th>
                                    <th>{{ __('Number of books used') }}</th>
                                    <th>{{ __('GIVEN') }} - {{ __('Debtors') }} </th>
                                    <th>{{ __('TAKEN') }}</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach ($debtors as $debtor)
                                    @if (isset($debtor->reader))

                                        <tr>
                                            <td>{{ $debtor->id }}</td>
                                            <td>
                                                <a href="{{ route('users.show', [app()->getLocale(), $debtor->reader->id]) }}" target="__blank">
                                                    {!! $debtor->reader ? $debtor->reader->name : '' !!}
                                                </a>
                                                <br>
                                                {{ __('Email') }} : <a
                                                    href="mailTo:{!! $debtor->reader ? $debtor->reader->email : '' !!}">{!! $debtor->reader ? $debtor->reader->email : '' !!}</a>
                                                <br>
                                                {{ __('Inventar Number') }} :
                                                <div class="text-left">
                                                    @if ( $debtor->reader->inventar_number)

                                                        @if (env('USER_BAR_CODE_TYPE')=='QRCODE')
                                                            {!! QrCode::size(100)->generate($debtor->reader->inventar_number); !!}
                                                        @else
                                                            @php
                                                                $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                                                echo $generator->getBarcode($debtor->reader->inventar_number, $generator::TYPE_CODE_128, 2.30);

                                                            @endphp
                                                        @endif
                                                        <br>
                                                        {{ $debtor->reader->inventar_number }}

                                                    @endif
                                                </div>
                                            </td>
                                            <td> {{ $debtor->total_count }} </td>
                                            <td> {{ $debtor->given_count }} </td>
                                            <td> {{ $debtor->taken_count }} </td>

                                            <td>
                                                <a class="btn btn-sm btn-primary " target="_blank" href="{{ route('debtors.show', [app()->getLocale(), $debtor->reader_id, 'status' => $status]) }}"> {{ __('Show') }}</a>
                                                {{-- <a class="btn btn-sm btn-success" href="{{ route('debtors.edit', [app()->getLocale(), $debtor->id]) }}"> {{ __('Edit') }}</a>
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">{{ __('Delete') }}</button> --}}
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($debtors->count() > 0)
                            {!! $debtors->appends(Request::all())->links('vendor.pagination.default') !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>
    {!! $chart->script() !!}

@endsection
