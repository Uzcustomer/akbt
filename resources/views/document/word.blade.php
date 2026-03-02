<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 16px;
        }
        .title-center {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }
        .right {
            text-align: right;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top:20px;
        }
        table th, table td {
            border: 1px solid #000;
            padding: 5px;
            vertical-align: top;
        }
        .no-border td {
            border: none !important;
        }
    </style>
</head>

<body>

<h3 class="right">Tasdiqlayman</h3>
<h3 class="right">TDYU Axborot – resurs</h3>
<h3 class="right">markazi direktori _____________________</h3>

<br>

<p class="title-center">Dalolatnoma № {{ $document->number }}</p>

<div style="display:flex; justify-content:space-between; font-size:18px;">
    <div>Toshkent</div>
    <div>{{ $document->deed_date }}</div>
</div>

<br>

<p style="text-align: justify;">
    Bizlar, quyida imzo chekuvchilar: {{ $document->body }}
</p>

<table>
    <thead>
    <tr>
        <th>№</th>
        <th>Kitob nomi, muallifi, nashr yili</th>
        <th>Soni</th>
        <th>Narxi</th>
        <th>Umumiy summa</th>
    </tr>
    </thead>
    <tbody>

    @php $copies=0; $total=0; @endphp

    @foreach($resDocuments as $item)
        @php
            $sum = $item->resource->copies * $item->resource->price;
            $copies += $item->resource->copies;
            $total  += $sum;
        @endphp

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
                {{ $item->resource->title }} – {{ $item->resource->authors }}.
                {{ strtoupper(substr($item->resource->published_city,0,1)) }}.,
                {{ $item->resource->published_year }}
            </td>
            <td>{{ $item->resource->copies }}</td>
            <td>{{ number_format($item->resource->price, 2, ',', '') }}</td>
            <td>{{ number_format($sum, 2, ',', '') }}</td>
        </tr>
    @endforeach

    <tr>
        <td></td>
        <td><b>Jami:</b></td>
        <td><b>{{ $copies }}</b></td>
        <td></td>
        <td><b>{{ number_format($total, 2, ',', '') }}</b></td>
    </tr>

    </tbody>
</table>

<br><br>

<p>
    Summa  {{ number_format($total, 0, '', ' ') }} so‘mli adabiyotlar ARM balansiga olindi.
</p>

<br><br>

<table class="no-border">
    <tr>
        <td><b>Bosh kut.</b> ____________________</td>
        <td><b>Bibliograf.</b> ____________________</td>
    </tr>
</table>

</body>
</html>
