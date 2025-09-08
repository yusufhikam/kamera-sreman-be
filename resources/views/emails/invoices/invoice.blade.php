<style>
    #table{
        font-size: small;
        border: 1px solid black;
        padding:0px;
        margin-bottom: 1rem;
    }

    #thead {
        border: 1px solid black;
        text-align: center;
    }

    #tbody tr td{
        text-align: center;
        margin:opx;
    }

</style>




<x-mail::message>
    
# INVOICE # INV-01K3K7KK052HS00AN06K784WHK


Hello, {{$rent->user->name}}

Terima kasih sudah melakukan penyewaan kamera pada kami. Berikut adalah detail unit yang kamu sewa:

<?php 
    $category = $rent->rentItems->first()->unit->category->name;
    $brand = $rent->rentItems->first()->unit->brand->name;
    $unit = $rent->rentItems->first()->unit->name;
?>


<table id="table">
    <thead id="thead">
        <tr>
            <th>Unit</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
            <th>Jaminan</th>
            <th>Metode Bayar</th>
            <th>Total Pembayaran</th>
        </tr>
    </thead>
    <tbody id="tbody">
        <tr>
            <td>{{$category}} {{$brand}} {{$unit}}</td>
            <td>{{$rent->start_date}}</td>
            <td>{{$rent->end_date}}</td>
            <td>{{$rent->jaminan}}</td>
            <td>{{$rent->payment_method}}</td>
            <td>Rp {{ number_format($rent->total_price, 0)}}</td>
        </tr>
    </tbody>
</table>



Jangan sampai telat mengembalikan unit ya, karena akan dikenakan denda Rp 50.000 / hari.

<a href='{{env('FRONTEND_URL')}}/terms-conditions' style="text-align: center;">
    <h4>Terms & Conditions cek disini</h4>
</a>

Terimakasih,<br>
<h1>Kamera Sreman Rembang</h1>
</x-mail::message>
