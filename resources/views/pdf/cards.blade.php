<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

    <meta http-equiv="x-ua-compatible" content="ie=edge">

    @hasSection('title')
        <title>@yield('title') - {{ config('app.name') }}</title>
    @else
        <title>{{ config('app.name') }}</title>
    @endif

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

    <style>
        [x-cloak] {
            display: none;
        }

        @media print {

            header,
            footer,
            aside,
            form,
            .notprint {
                display: none;
            }

            #printElement {
                display: flex;
            }

            .Details {
                color: white;
                text-align: center;
                padding: 5px;
                font-size: 20px;
                background-color: #8338ec;
                text-transform: uppercase;
                -webkit-print-color-adjust: exact;
            }

        }

        .font {
            height: 375px;
            width: 250px;
            position: relative;
            border-radius: 10px;
        }


        .bottom {
            height: 70%;
            width: 100%;
            background-color: white;
            position: absolute;
        }

        .top img {
            /* height: 150px;
            width: 150px;
            border-radius: 10px;
            left: 30px;
            top: 5px; */
        }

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
            width: 490px;
            background-color: #ffffff;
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
            line-height: 15px;
        }

        .logo {
            width: 46%;
            height: 40px;
        }

        .mb-10 {
            margin-bottom: 10px
        }

    </style>
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- Main content -->
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="container">
                                    @if (count($users) > 0)
                                        <div class="row">
                                            @php
                                                $i=1;
                                            @endphp
                                            @foreach ($users as $k=>$user)

                                                @if ($user->profile != null)
                                                    <div class="back">
                                                        <h1 class="Details"> {!! $user->profile->organization ? $user->profile->organization->title : '' !!}</h1>
                                                        <div class="row">
                                                            <div class="col-md-4" style="width: 40%;">
                                                                <div class="top text-center">
                                                                    <div class="">
                                                                        @if ($user->profile->image)
                                                                            <div class="align-items-left">
                                                                                <img
                                                                                    src="/storage/{{ $user->profile->image }}"
                                                                                    style="width: 120px;max-width: 150px; height: 120px">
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
                                                            <div class="col-md-7" style="width: 60%;">
                                                                <div class="details-info">
                                                                    <div class=" text-center"
                                                                         style="margin-bottom: 6px;">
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

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group text-center">
                                                                <span style="display:block;margin-top: -3px;line-height: 15px;font-size: 14px;">
                                                                    @if (env('APP_NAME')!='AKBT_TSUL_ARS')
                                                                        {!! $user->profile->organization ? $user->profile->organization->address : '' !!}
                                                                    @endif
                                                                </span>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if( $i%10==0)
                                                         <div class="col-md-12">
                                                            <br>
                                                            <br>
                                                            <br>
                                                            <br>
                                                             {{-- <h1>&nbsp;</h1> --}}
                                                        </div>

                                                 @endif
                                                 @php
                                                     $i++;
                                                 @endphp
                                            @endforeach

                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- ./wrapper -->
    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="{{ asset('dist/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('dist/js/bootstrap.min.js') }}"></script>

    {{-- <script src="{{asset('dist/js/jquery.min.js')}}"></script> --}}

    <script src="{{ asset('js/app.js') }}"></script>

    <!-- InputMask -->
    <script src="{{ asset('dist/js/jquery.inputmask.bundle.min.js') }}"></script>
    <!-- Bootstrap Switch -->
    <script src="{{ asset('dist/js/bootstrap-switch.min.js') }}"></script>
    <!-- Select2 -->
    <script src="{{ asset('dist/js/select2.full.min.js') }}"></script>
    <script>
        window.onload = function() {
            window.print();
            setTimeout(function() {
                window.close();
            }, 1);
        }
    </script>

</body>

</html>
