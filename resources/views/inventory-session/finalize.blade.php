@extends('layouts.app')

@section('template_title')
    {{ $inventorySession->name ?? __('Show') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ __('Inventory Session') }}</h1>
                <p class="breadcrumbs">
                    <span><a href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i><a
                            href="{{ url(app()->getLocale() . '/admin/inventory-sessions') }}">{{ __('Inventory Session') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span> {{ $booksType->title ?? __('Show') }}
                </p>
            </div>
            <div>
                <a href="{{ url()->previous() }}" class="btn btn-primary">{{ __('Back') }}</a>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="ec-cat-list card card-default">
                    <div class="card">
                        <div class="card-body">

                            <div class="form-group">
                                <strong>{{__('Code')}}:</strong>
                                {{ $inventorySession->code }}
                            </div>
                            <div class="form-group">
                                <strong>{{__('Inventory section')}}:</strong>
                                @if($inventorySession->department)
                                    <strong>{{ $inventorySession->department->organization->title }}</strong>
                                    <br>
                                    <span
                                        class="text-secondary">{{ $inventorySession->department->branch->title }}</span>
                                    <br>
                                    <span class="text-primary">{{ $inventorySession->department->title }}</span>
                                @endif
                            </div>
                            <div class="form-group">
                                <strong>{{__('Started At')}}:</strong>
                                {{ $inventorySession->started_at }}
                            </div>
                            <div class="form-group">
                                <strong>{{__('Status')}}:</strong>
                                {{ $inventorySession->status }}
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($inventories != null && $inventories->count()>0)
            <div class="row">
                <div class="col-12">
                    <div class="ec-vendor-list card card-default">
                        <div class="card-body">
                            <div class="table-responsive">

                                <table class="table table-striped table-hover">
                                    <thead class="thead">
                                    <tr>
                                        <th>No</th>

                                        <th>{{__("Bibliographic record")}}</th>
                                        <th class="text-center">{{ __('is RFID isset?') }}</th>
                                        <th>{{__("In which section should the book be stored?")}}</th>
                                        <th>{{__("Is Book Correct Place")}}</th>
                                        <th>{{__("Status")}}</th>


                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($inventories as $inventoryDetail)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            <td>
                                                {!!\App\Models\Book::GetBibliographicById($inventoryDetail->book_id )!!}
                                                <br>
                                                <div class="text-center">
                                                    @if (env('BAR_CODE_TYPE')=='QRCODE')
                                                        {!! QrCode::size(100)->generate($inventoryDetail->bar_code); !!}

                                                    @else
                                                        @php
                                                            $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                                            echo $generator->getBarcode($inventoryDetail->bar_code, $generator::TYPE_CODE_128, 2.30);

                                                        @endphp
                                                    @endif
                                                    <br>
                                                    {{ $inventoryDetail->bar_code }}

                                                </div>

                                            </td>
                                            <td>
                                                {!! $inventoryDetail->rfid_tag_id != null
                                               ? '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>'
                                               : '<span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>' !!}
                                                <br> {{$inventoryDetail->rfid_tag_id}}

                                            </td>
                                            <td>

                                                @if($inventoryDetail->department)
                                                    <strong>{{ $inventoryDetail->department->organization->title }}</strong>
                                                    <br>
                                                    <span
                                                        class="text-secondary">{{ $inventoryDetail->department->branch->title }}</span>
                                                    <br>
                                                    <span
                                                        class="text-primary">{{ $inventoryDetail->department->title }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                {!! $inventoryDetail->is_correct_place == 1
                                                    ? '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>'
                                                    : '<span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>' !!}

                                                {{--                                            @if($inventoryDetail->department && $inventoryDetail->is_correct_place == 0)--}}
                                                {{--                                                <br>--}}
                                                {{--                                                <strong>{{ $inventoryDetail->department->organization->title }}</strong>--}}
                                                {{--                                                <br>--}}
                                                {{--                                                <span--}}
                                                {{--                                                    class="text-secondary">{{ $inventoryDetail->department->branch->title }}</span>--}}
                                                {{--                                                <br>--}}
                                                {{--                                                <span class="text-primary">{{ $inventoryDetail->department->title }}</span>--}}
                                                {{--                                            @endif--}}

                                            </td>

                                            <td>
                                                @if($inventoryDetail->is_scanned)
                                                    <span class="text-primary">{{__('SCANNER_SCANNED')}}</span>
                                                @else
                                                    <span class="text-secondary">{{__('NOT_SCANNED')}}</span>
                                                @endif
                                            </td>
                                            <td>

                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if ($inventories->count() > 0)
                                {!! $inventories->appends(Request::all())->links('vendor.pagination.default') !!}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
@endsection
