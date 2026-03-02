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

        @if($inventoryDetails != null && $inventoryDetails->count()>0)
            <div class="row">
                <div class="col-12">
                    <div class="ec-vendor-list card card-default">
                        <div class="card-body">
                            <div class="table-responsive">

                                <table class="table table-striped table-hover">
                                    <thead class="thead">
                                    <tr>
                                        <th>No</th>

                                        <th>Book Inventar</th>
                                        <th>{{__("In which section should the book be stored?")}}</th>
                                        <th>{{__("Is Book Correct Place")}}</th>


                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($inventoryDetails as $inventoryDetail)
                                        <tr>
                                            <td>{{ ++$i }}</td>

                                            <td>
                                                @if($inventoryDetail->book_inventar_id)
                                                    {!!\App\Models\Book::GetBibliographicById($inventoryDetail->bookInventar->book_id )!!}
                                                    <br>
                                                    <div class="text-center">
                                                        @if (env('BAR_CODE_TYPE')=='QRCODE')
                                                            {!! QrCode::size(100)->generate($inventoryDetail->bookInventar->bar_code); !!}

                                                        @else
                                                            @php
                                                                $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                                                echo $generator->getBarcode($inventoryDetail->bookInventar->bar_code, $generator::TYPE_CODE_128, 2.30);

                                                            @endphp
                                                        @endif
                                                        <br>
                                                        {{ $inventoryDetail->bookInventar->bar_code }}

                                                    </div>
                                                @endif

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

{{--                                            <td>--}}
{{--                                                @if($inventoryDetail->isActive==\App\Models\InventoryDetail::$ACTIVE)--}}
{{--                                                    {{__('Active')}}--}}
{{--                                                @elseif($inventoryDetail->isActive==\App\Models\InventoryDetail::$SCANNER_SCANNED)--}}
{{--                                                    <span class="text-primary">{{__('SCANNER_SCANNED')}}</span>--}}
{{--                                                @elseif($inventoryDetail->isActive==\App\Models\InventoryDetail::$NOT_SCANNED)--}}
{{--                                                    <span class="text-secondary">{{__('NOT_SCANNED')}}</span>--}}
{{--                                                @endif--}}
{{--                                            </td>--}}
                                            <td>

                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if ($inventoryDetails->count() > 0)
                                {!! $inventoryDetails->appends(Request::all())->links('vendor.pagination.default') !!}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
@endsection
