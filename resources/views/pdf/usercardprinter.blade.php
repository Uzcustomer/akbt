<!doctype html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0">
    <title>ID Card (Back)</title>

    <style>
        /* === CR80 CARD SIZE (85.6 x 53.98 mm) === */
        @page {
            size: 85.6mm 53.98mm;
            margin: 0;
        }

        html, body {
            width: 85.6mm;
            height: 53.98mm;
            margin: 0;
            padding: 0;
            font-family: "Inter", Arial, sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            background: #ffffff;
        }

        .card {
            position: relative;
            width: 85.6mm;
            height: 53.98mm;
            border-radius: 2mm;
            background: linear-gradient(135deg, #ffffff 0%, #f4f4f4 100%);
            box-sizing: border-box;
            padding: 4mm;
            overflow: hidden;
        }

        .org-title {
            text-align: center;
            font-size: 4mm;
            font-weight: 700;
            color: #111;
            margin-bottom: 2.5mm;
        }

        .content {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 4mm;
        }

        .photo-zone {
            width: 25mm;
            text-align: center;
        }

        .photo-zone img {
            width: 22mm;
            height: 26mm;
            border-radius: 2mm;
            object-fit: cover;
            border: 0.5mm solid #ccc;
            background: #fff;
        }

        .photo-zone .username {
            font-size: 2.8mm;
            font-weight: 600;
            margin-top: 1mm;
            color: #111;
        }

        .details {
            flex: 1;
            font-size: 2.6mm;
            color: #222;
            line-height: 1.3;
        }

        .details b {
            font-weight: 600;
            color: #111;
        }

        .barcode-zone {
            margin-bottom: 2mm;
            text-align: center;
        }

        .barcode-zone svg, .barcode-zone img {
            height: 15mm;
        }

        .barcode-zone span {
            display: block;
            font-size: 2.5mm;
            margin-top: 0.5mm;
            color: #333;
        }

        .footer {
            position: absolute;
            bottom: 2mm;
            left: 4mm;
            right: 4mm;
            text-align: center;
            font-size: 2.4mm;
            color: #333;
            line-height: 1.2;
        }

        .footer span {
            display: block;
        }
    </style>
</head>
<body>
<div class="card">
    @if ($user->profile)
        <div class="org-title">
            {{ $user->profile->organization->title ?? '' }}
        </div>

        <div class="content">
            <div class="photo-zone">
                @if ($user->profile->image)
                    <img src="{{ asset('storage/' . $user->profile->image) }}" alt="photo">
                @else
                    {{ __('No image') }}
                @endif
                <div class="username">{{ $user->name }}</div>
            </div>

            <div class="details">
                <div class="barcode-zone">
                    @if($user->inventar_number)
                        @if (env('USER_BAR_CODE_TYPE') == 'QRCODE')
                            {!! QrCode::size(80)->generate($user->inventar_number) !!}
                        @else
                            @php
                                $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                                echo $generator->getBarcode($user->inventar_number, $generator::TYPE_CODE_128, 1.6, 30);
                            @endphp
                        @endif
                        <span>{{ $user->inventar_number }}</span>
                    @endif
                </div>

                @if($user->aboniment_id)
                    <div><b>{{ __('Abonement ID') }}:</b> {{ $user->aboniment_id }}</div>
                @endif
                @if ($user->profile->faculty_id)
                    <div><b>{{ __('Faculty') }}:</b> {{ $user->profile->faculty->title ?? '' }}</div>
                @endif
                @if($user->profile->kursi)
                    <div><b>{{ __('Course') }}:</b> {{ $user->profile->kursi }}</div>
                @endif
                <div><b>{{ __('Date of joining') }}:</b> {{ \Carbon\Carbon::parse($user->created_at)->format('d-m-Y') }}</div>
            </div>
        </div>

        <div class="footer">
            @if (env('APP_NAME') != 'AKBT_TSUL_ARS')
                <span>{{ $user->profile->organization->address ?? '' }}</span>
            @endif
        </div>
    @endif
</div>

<script>
    window.onload = function () {
        window.print();
        setTimeout(function() {
            window.close();
        }, 1);
    }
</script>
</body>
</html>
