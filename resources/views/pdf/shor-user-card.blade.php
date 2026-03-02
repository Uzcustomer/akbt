<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
        }
        /* 9 cm x 13.5 cm format */
        .card {
            border: 1px solid #000;
            padding: 2mm;               /* Sm o‘rniga mm PDFda aniqroq */
            height: 9cm;
            width: 13.5cm;
            box-sizing: border-box;
            page-break-inside: avoid;
        }

        .form-card {
            border: 1px solid #000;
            padding: 5px;
            width: 9cm;
            height: 13.5cm;
            box-sizing: border-box;
            page-break-inside: avoid;
        }

        /* Jadval sarlavha */
        .table-header {
            text-align: center;
            width: 100%;
            border-collapse: collapse;
        }
        .table-header td {
            border: 1px solid #000;
            padding: 2px;
            text-align: center;
        }

        .title {
            text-align: center;
            font-weight: bold;
            margin: 4px 0 6px;
            font-size: 11px;
        }

        .row {
            margin-bottom: 4px;
        }

        .line {
            border-bottom: 1px solid #000;
            display: inline-block;
            width: 100%;
            min-height: 16px;
        }

        .lineUnder {
            border-bottom: 1px solid #000;
            display: inline-block;
            width: 100%;
            padding-top: 2px;
            min-height: 16px;
        }

        .separator {
            border-top: 1px solid #000;
            margin: 10px 0;
        }

        .photo-box {
            width: 3cm;
            height: 3cm;
            border: 1px solid #000;
            overflow: hidden;
        }

        .top-section table {
            width: 100%;
        }

        /* Agar yonma-yon chiqarmoqchi bo'lsangiz */
        .page-2col {
            display: flex;
            gap: 5mm;
        }
    </style>

    <title>{{ $user->name ?? '' }}</title>
</head>
<body>
<div class="card">
    <table class="table-header">
        <tr>
            <td style="width:30%"></td>
            <td style="width:40%">№ <b>{{ $user->aboniment_id ?? '' }}</b></td>
            <td style="width:30%"></td>
        </tr>
    </table>

    <div class="title">{{__("LIBRARY REGISTRATION CARD")}}</div>

    <div class="row"><span class="line"> <b>{{__("F.I.O")}}:</b> {{ $user->name ?? '' }}</span></div>
    <div class="row"><span class="line"> <b>{{__("Address")}}:</b> {{ $user->profile->address ?? '' }}</span></div>
    <div class="row"><span class="line"> <b>{{__("Phone Number")}}:</b> {{ $user->profile->phone_number  ?? '' }}</span>
    </div>

    <div class="row">
        <span class="label">{{__("Faculty")}}:</span>
        <span class="line"
              style="width:60%">{!! $user->profile->faculty_id ? $user->profile->faculty->title : '' !!}</span>,
        <span class="label">{{__("Course")}}</span>
        <span class="line" style="width:15%">{{ $user->profile->kursi ?? '' }}</span>
    </div>
    <div class="row">
        <span class="line"> <b>{{__("Year, month, day of birth")}}:</b> {{ $user->profile->date_of_birth ?? '' }}</span>
    </div>
    <div class="row">
        <span class="line"> <b>{{__("Date of joining the ARM")}}:</b> {{ \Carbon\Carbon::parse($user->created_at)->format('d-m-Y') ?? '' }}</span>
    </div>
</div>
</div>
<br>
<div class="form-card">
    <div class="top-section">
        <table>
            <tr>
                <td style="width:40%">
                    <div class="photo-box">
                        @if ($user->profile->image && file_exists('storage/'.$user->profile->image))
                            {{--                            <img src="{{ asset('storage/'.$user->profile->image) }}" width="100%" height="100%">--}}
                            @php
                                $path = public_path('storage/'.$user->profile->image);
                                $type = pathinfo($path, PATHINFO_EXTENSION);
                                $data = base64_encode(file_get_contents($path));
                                $base64 = 'data:image/' . $type . ';base64,' . $data;
                            @endphp

                            <img src="{{ $base64 }}" width="100%" height="100%">
                        @endif
                    </div>
                </td>
                <td style="width:40%; ">
                    <span style="border: 1px solid #000; padding: 5px 2px">
                        № <b>{{ $user->aboniment_id ?? '' }}</b></span>

                </td>
                <td style="width:20%"></td>
            </tr>
        </table>
    </div>

    <div class="title">{{__("LIBRARY FORM")}}</div>

    <div class="row"><span class="line"><b>{{__("F.I.O")}}:</b> {{ $user->name ?? '' }}</span></div>
    <div class="row"><span class="line"><b>{{__("Year, month, day of birth")}}:</b> {{ $user->profile->date_of_birth?? '' }}</span>
    </div>
    <div class="row"><span
            class="line"> <b>Passport &#8470;:</b> {{ $user->profile->passport_seria_number ?? '' }}</span></div>
    <div class="row"><span class="line"> <b>{{__("Phone Number")}}:</b> {{ $user->profile->phone_number  ?? '' }}</span>
    </div>
    <div class="row"><span class="line"> <b>{{__("Faculty")}}:</b> {!! $user->profile->faculty_id ? $user->profile->faculty->title : '' !!}</span>
    </div>

    <div class="row lineUnder "><b>{{__("Address")}}:</b>{{ $user->profile->address ?? '' }}</div>


    <div class="row">{{__("I follow the rules of the ARM.")}}</div>
    <div class="row lineUnder"><b>{{__("Reader's signature")}}:</b></div>
    <div class="row lineUnder"><b>{{__("Date of membership")}}:</b>
        («{{ \Carbon\Carbon::parse($user->created_at)->format('d-m-Y') ?? '' }}»)
    </div>

    <div class="row lineUnder"><span class="label">{{__("Signature of the ARM employee")}}:</span></div>
</div>
</body>
</html>
