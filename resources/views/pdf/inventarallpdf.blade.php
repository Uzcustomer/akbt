<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>Book Labels</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }
        .label {
            display: inline-block;
            margin: 8px 5px;
            text-align: center;
        }
        .barcode {
            margin: 4px auto;
        }
    </style>
</head>
<body>
@foreach ($bookInventars as $k => $book_inventar)
    <div class="label">
        @if (env('BAR_CODE_TYPE')=='QRCODE')
            {{-- Instead of {!! QrCode::size(80)->generate($book_inventar->inventar_number) !!} --}}
            @if($book_inventar->bar_code == null)
                <img src="data:image/png;base64, {!! base64_encode(
                QrCode::format('svg')->size(80)->generate($book_inventar->inventar_number)
            ) !!} " alt="qr" style="width:80px; height:80px;" />
                <br>
                <div class="barcode-value" style=" font-weight: bold;">
                    {{ $book_inventar->inventar_number }}
                </div>
            @else
                <img src="data:image/png;base64, {!! base64_encode(
                QrCode::format('svg')->size(80)->generate($book_inventar->bar_code)
            ) !!} " alt="qr" style="width:80px; height:80px;" />
                <br>
                <div class="barcode-value" style=" font-weight: bold;">
                    {{ $book_inventar->bar_code }}
                </div>
            @endif

        @else
            @php
                $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                $barcode = base64_encode($generator->getBarcode($book_inventar->bar_code, $generator::TYPE_CODE_128, 2));
            @endphp

            <img src="data:image/png;base64,{{ $barcode }}" alt="barcode" style="width:200px; height:50px;" />
            <br>

            <div class="barcode-value" style=" font-weight: bold;">
                {{ $book_inventar->bar_code }}
            </div>
        @endif
    </div>
@endforeach
</body>
</html>
