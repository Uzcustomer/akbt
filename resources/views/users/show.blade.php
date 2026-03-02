@extends('layouts.app')

@section('template_title')
    {{ $user->name ?? __('Show') }}
@endsection

@section('content')
    <div class="content">
        <div class="breadcrumb-wrapper breadcrumb-contacts">
            <div>
                <h1>{{ $user->name ?? __('Show') }}</h1>
                <p class="breadcrumbs">
                    <span><a href="{{ route('admin.home', app()->getLocale()) }}">{{ __('Home') }}</a></span>
                    <span><i class="mdi mdi-chevron-right"></i></span> {{ __('Show') }}
                </p>
            </div>
            <div>
                <a class="btn btn-success" href="{{ route('users.edit', [app()->getLocale(), $user->id]) }}">
                    {{ __('Edit') }}</a> |
                <a href="{{ url()->previous() }}" class="btn btn-primary">{{ __('Back') }}</a>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="ec-cat-list card card-default">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <strong>{{ __('IsActive') }}:</strong>
                                        {!! $user->status == 1
                                            ? '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>'
                                            : '<span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>' !!}
                                    </div>
                                    <div class="form-group">
                                        <strong>{{ __('Name') }}:</strong>
                                        {{ $user->name }}
                                    </div>

                                    <div class="form-group">
                                        <strong>{{ __('Email') }}:</strong>
                                        {{ $user->email }}
                                    </div>

                                    <div class="form-group">
                                        <strong>{{ __('Aboniment Id') }}:</strong>
                                        {{ $user->aboniment_id }}
                                    </div>
                                    <div class="form-group">
                                        <strong>{{ __('Form Of Education') }}:</strong>
                                        {!! $user->form_of_education_id ? $user->formEducation->title : '' !!}
                                    </div>

                                    <div class="form-group">
                                        <strong>{{ __('Roles') }}:</strong>
                                        @if (!empty($user->getRoleNames()))
                                            @foreach ($user->getRoleNames() as $val)
                                                <label class="badge badge-purple">{{ $val }}</label>
                                            @endforeach
                                        @endif
                                    </div>
                                    <div class="form-group">
                                        <strong>{{ __('Bar code') }}:</strong>
                                        <div>
                                            @if(($user->inventar_number))

                                                @if (env('USER_BAR_CODE_TYPE')=='QRCODE')
                                                    {!! QrCode::size(100)->generate($user->inventar_number); !!}
                                                @else
                                                    @php
                                                        $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                                        echo $generator->getBarcode($user->inventar_number, $generator::TYPE_CODE_128, 2.30);

                                                    @endphp
                                                @endif
                                            @endif
                                            <br>
                                            {{ $user->inventar_number }}
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <strong>{{ __('Created At') }}:</strong>
                                        {{ $user->created_at }}
                                    </div>
                                    <div class="form-group">
                                        <strong>{{ __('Updated At') }}:</strong>
                                        {{ $user->updated_at }}
                                    </div>

                                    <style>


                                        .bottom p {
                                            position: relative;
                                            top: 60px;
                                            text-align: center;
                                            text-transform: capitalize;
                                            font-weight: bold;
                                            font-size: 20px;
                                            text-emphasis: spacing;
                                        }

                                        .bottom .desi {
                                            font-size: 12px;
                                            color: grey;
                                            font-weight: normal;
                                        }

                                        .bottom .no {
                                            font-size: 15px;
                                            font-weight: normal;
                                        }

                                        .barcode img {
                                            height: 150px;
                                            width: 150px;
                                            text-align: center;
                                        }

                                        .barcode {
                                            text-align: center;
                                            position: absolute;
                                            top: -7px;
                                            right: -10px;
                                        }


                                        .back {
                                            /*height: 243px;*/
                                            width: 518px;
                                            background-color: #ffffff;
                                            border: 1px solid #8338ec;
                                        }

                                        .qr img {
                                            height: 80px;
                                            width: 100%;
                                            margin: 20px;
                                            background-color: white;
                                        }

                                        .Details {
                                            color: white;
                                            text-align: center;
                                            padding: 5px;
                                            font-size: 15px;
                                            background-color: #8338ec;
                                            margin-bottom: 10px;
                                            text-transform: uppercase;
                                        }


                                        .details-info {
                                            line-height: 16px;
                                        }

                                        .logo {
                                            width: 46%;
                                            height: 40px;
                                        }

                                        .mb-10 {
                                            margin-bottom: 10px
                                        }
                                    </style>

                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card">

                                                <div class="card-body">
                                                    <div class="container">
                                                        @if ($user->profile != null)
                                                            <div class="back">
                                                                <h1 class="Details"> {!! $user->profile->organization ? $user->profile->organization->title : '' !!}</h1>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <div class="top text-center">
                                                                            <div class="">
                                                                                @if ($user->profile->image)
                                                                                    <div class="align-items-left">
                                                                                        <img
                                                                                                src="/storage/{{ $user->profile->image }}"
                                                                                                style="width: 120px;max-width: 150px;max-height: 120px;">
                                                                                    </div>
                                                                                @else
                                                                                    {{ __('No image') }}
                                                                                @endif
                                                                            </div>
                                                                            <div class="">
                                                                                <strong>{{ $user->name }}</strong>
                                                                            </div>

                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-7">
                                                                        <div class="details-info">
                                                                            <div class=" text-center"
                                                                                 style="line-height: 17px; margin-bottom: 3px">
                                                                                @if(($user->inventar_number))

                                                                                    @if (env('USER_BAR_CODE_TYPE')=='QRCODE')
                                                                                        {!! QrCode::size(100)->generate($user->inventar_number); !!}
                                                                                    @else
                                                                                        @php
                                                                                            $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                                                                            echo $generator->getBarcode($user->inventar_number, $generator::TYPE_CODE_128, 2.30);

//                                                                                            echo '<img src="data:image/png;base64,' . base64_encode($generator->getBarcode($user->inventar_number, $generator::TYPE_CODE_128)) . '">';
                                                                                        @endphp
                                                                                    @endif
                                                                                @endif
                                                                                <br>
                                                                                <span>{{ $user->inventar_number }}</span>
                                                                            </div>
                                                                            @if($user->aboniment_id)
                                                                                <div class="mb-10">
                                                                                    <b>{{ __('Aboniment Id') }}
                                                                                        :</b> {{ $user->aboniment_id }}
                                                                                </div>
                                                                            @endif
                                                                            @if ($user->profile->faculty_id)
                                                                                <div class="mb-10">
                                                                                    <b>{{ __('Faculty') }}
                                                                                        :</b> {!! $user->profile->faculty_id ? $user->profile->faculty->title : '' !!}
                                                                                </div>
                                                                            @endif
                                                                            @if($user->profile->kursi)
                                                                                <div class="mb-10">
                                                                                    <b>{{__("Course")}}:</b>
                                                                                    {{ $user->profile->kursi ?? '' }}
                                                                                </div>
                                                                            @endif

                                                                            <div class="mb-10">
                                                                                <b>{{__("Date of joining")}}
                                                                                    :</b> {{ \Carbon\Carbon::parse($user->created_at)->format('d-m-Y') ?? '' }}
                                                                            </div>
                                                                            {{--                                                                            @if ($user->profile->date_of_birth)--}}
                                                                            {{--                                                                                <div class="mb-10">--}}
                                                                            {{--                                                                                    <b>{{ __('Date Of Birth') }}:</b>--}}
                                                                            {{--                                                                                    {{ $user->profile->date_of_birth }}--}}
                                                                            {{--                                                                                </div>--}}
                                                                            {{--                                                                            @endif--}}


                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr>
                                                                <div class="form-group text-center">
                                                                    <span
                                                                            style="display:block; margin-top:-12px;line-height: 15px;">
                                                                        {{-- Toshkent sh. Navoiy ko’chasi, 32 uy, 100011, Telefon(998-71)244-79-20 --}}

                                                                        @if (env('APP_NAME')!='AKBT_TSUL_ARS')

                                                                            {!! $user->profile->organization ? $user->profile->organization->address : '' !!}
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                                <div class="col-md-6">
                                    @if ($user->profile != null)
                                        <div class="form-group">
                                            <strong>{{ __('User image') }}:</strong>
                                            <div>
                                                @if ($user->profile->image)
                                                    <div class="align-items-left">
                                                        <img src="/storage/{{ $user->profile->image }}" width="100">
                                                    </div>
                                                @else
                                                    {{ __('No image') }}
                                                @endif
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <strong>{{ __('Phone Number') }}:</strong>
                                            {{ $user->profile->phone_number }}
                                        </div>

                                        <div class="form-group">
                                            <strong>{{ __('Date Of Birth') }}:</strong>
                                            {{ $user->profile->date_of_birth }}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('PIN') }}:</strong>
                                            {{ $user->profile->pnf_code }}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Passport series and number') }}:</strong>
                                            {{ $user->profile->passport_seria_number }}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Course') }}:</strong>
                                            {{ $user->profile->kursi }}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Reference Gender') }}:</strong>
                                            {!! $user->profile->referenceGender ? $user->profile->referenceGender->title : '' !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('User Type') }}:</strong>
                                            {!! $user->profile->userType ? $user->profile->userType->title : '' !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Organization') }}:</strong>
                                            {!! $user->profile->organization ? $user->profile->organization->title : '' !!}
                                        </div>

                                        <div class="form-group">
                                            <strong>{{ __('Branch') }}:</strong>
                                            {{--                                            @if ($user->profile->branch_id != null && $user->profile->branch != null)--}}
                                            {{--                                            @endif--}}
                                            {!! $user->profile->branch ? $user->profile->branch->title : '' !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Department') }}:</strong>
                                            {!! $user->profile->department ? $user->profile->department->title : '' !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Faculty') }}:</strong>
                                            {!! $user->profile->faculty ? $user->profile->faculty->title : '' !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Chair') }}:</strong>
                                            {!! $user->profile->chair ? $user->profile->chair->title : '' !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Group') }}:</strong>
                                            {!! $user->profile->group ? $user->profile->group->title : '' !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Address') }}:</strong>
                                            {!! $user->profile->address !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Created By') }}:</strong>
                                            {!! $user->profile->created_by ? $user->profile->createdBy->name : '' !!}
                                        </div>
                                        <div class="form-group">
                                            <strong>{{ __('Updated By') }}:</strong>
                                            {!! $user->profile->updated_by ? $user->profile->updatedBy->name : '' !!}
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xl-12 col-lg-12">
                                    <strong>{{ __('is RFID isset?') }}:</strong> {!! $user->rfid_tag_id != null
                                           ? '<span class="badge badge-success"><i class="mdi mdi-check-circle"></i></span>'
                                           : '<span class="badge badge-danger"><i class="mdi mdi-close-circle "></i></span>' !!}
                                    <br>
                                    {{$user->rfid_tag_id}}
                                    @if (Auth::user()->hasRole('SuperAdmin') && $user->rfid_tag_id != null)
                                        <br>
                                        <form method="POST"
                                              action="{{ route('users.removerfid', [app()->getLocale(), 'userId' => $user->id]) }}">
                                            @csrf
                                            <input name="type" type="hidden" value="DELETE">
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger btn-flat show_confirm"
                                                    data-toggle="tooltip">{{ __('Set null RFID') }}</button>
                                        </form>
                                        <br>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

{{--        <livewire:admin.users.user-statistics :user_id="$user->id" :year="$year"/>--}}

        <livewire:admin.books.debtor-statistics :user_id="$user->id"/>

        <div class="content">
            <div class="breadcrumb-wrapper breadcrumb-contacts">
                <div>
                    <h1>{{ __('Monthly statistics of employee') }}</h1>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="ec-vendor-list card card-default">

                        <div class="card-header">
                            <form action="{{ route('users.show', [app()->getLocale(), $user->id]) }}"
                                  method="GET" accept-charset="UTF-8" role="search" style="width: 100%;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="input-group input-daterange">
                                            <select class="form-control" name="year">
                                                <option disabled>{{ __('Select Year') }}</option>
                                                @foreach ($years as $y)
                                                    @if ($year == $y)
                                                        <option value="{{ $y }}" selected>
                                                            {{ $y }} </option>
                                                    @else
                                                        <option value="{{ $y }}">
                                                            {{ $y }} </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>


                                    </div>
                                </div>

                                <div class="card-footer">
                                    <button type="submit"
                                            class="btn btn-sm btn-primary float-left">{{ __('Search') }}</button>

                                    <a href="{{ route('users.show', [app()->getLocale(), $user->id]) }}"
                                       class="btn btn-sm btn-info ">{{ __('Clear') }}</a>

                                </div>
                            </form>

                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="thead">
                                    <tr>
                                        <th>{{ __('Title') }}</th>
                                        @foreach ($months as $k => $month)
                                            <th>{{ $month }}</th>
                                        @endforeach
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td colspan="13" class="text text-center">
                                            <h3>{{__('Statistics on inclusion of books in the database')}}</h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text text-right">
                                            {{__('Bibliographic record')}}: <br>
                                            {{__('Those attached to the branch')}}: <br>
                                            {{ __('In copy') }}: <br>
                                        </td>
                                        @foreach ($months as $k => $month)
                                            <td>
                                                <b>{!! \App\Models\Book::GetCountBookByUserByMonth($user->id, $year, $k)!!}</b>
                                                <br>
                                                <b>{!! \App\Models\BookInformation::GetCountBookInformationByUserByMonth($user->id, $year, $k)!!}</b>
                                                <br>
                                                <b>{!! \App\Models\BookInventar::GetCountBookCopyByUserByMonth($user->id, $year, $k)!!}</b>
                                                <br>
                                            </td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td colspan="13" class="text text-center">
                                            <h3>{{__('Receiving and issuing books')}}</h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text text-right">
                                            {{__('Issue of books')}}: <br>
                                            {{__('Number of books count')}}: <br>
                                        </td>
                                        @foreach ($months as $k => $month)
                                            <td>
                                                @php
                                                    $from = $year . '-' . $k;
                                                    $to = $year . '-' . $k;

                                                    $startMonth = Carbon\Carbon::createFromFormat('Y-m', $from)->startOfMonth();
                                                    $endMonth = Carbon\Carbon::createFromFormat('Y-m', $to)->endOfMonth();

                                                @endphp
                                                <b>{!! \App\Models\Debtor::GetCountBookByUserByTwoMonth($user->id, $startMonth, $endMonth, \App\Models\Debtor::$GIVEN)!!}</b>
                                                <br>
                                                <b>{!! \App\Models\Debtor::GetCountBookByUserByTwoMonth($user->id, $startMonth, $endMonth, \App\Models\Debtor::$TAKEN)!!}</b>
                                            </td>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <td colspan="13" class="text text-center">
                                            <h3>{{__('Add users to the program')}}</h3>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text text-right">
                                            {{__('Issue of books')}}: <br>
                                        </td>
                                        @foreach ($months as $k => $month)
                                            <td>
                                                @php
                                                    $from = $year . '-' . $k;
                                                    $to = $year . '-' . $k;
                                                    $startMonth = Carbon\Carbon::createFromFormat('Y-m', $from)->startOfMonth();
                                                    $endMonth = Carbon\Carbon::createFromFormat('Y-m', $to)->endOfMonth();
                                                @endphp
                                                <b>{!! \App\Models\UserProfile::GetCountUsersByUserByTwoMonth($user->id, $startMonth, $endMonth) !!}</b>
                                                <br>
                                            </td>
                                        @endforeach
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="clear"></div>
                        </div>
                    </div>
                </div>
            </div>


        </div>

        <livewire:admin.users.user-books-component :user_id="$user->id"/>

        <livewire:admin.users.entered-user-component :user_id="$user->id"/>
        <livewire:admin.users.give-take-book-user-component :user_id="$user->id"/>


    </div>
@endsection
