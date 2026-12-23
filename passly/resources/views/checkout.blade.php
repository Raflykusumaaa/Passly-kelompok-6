@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="crumb">Checkout</div>
<h1>Checkout</h1>

<form method="POST" action="{{ route('orders.store') }}">
    @csrf
    <div class="box">
        <b>Data pemesan</b>
        <div class="row" style="margin-top:8px">
            <input name="name" placeholder="Nama lengkap" value="{{ old('name') }}">
            <input name="email" placeholder="Email" value="{{ old('email') }}">
        </div>
    </div>

    <div class="box">
        <b>Metode pembayaran</b>

        <label class="pay">
            <span class="pay-body">
                <span class="pay-title">QRIS</span>
                <span class="pay-sub">
                    <i class="badge">DANA</i><i class="badge">GoPay</i><i class="badge">OVO</i><i class="badge">ShopeePay</i> dan aplikasi lainnya
                </span>
            </span>
            <input type="radio" name="payment" value="qris" checked>
        </label>

        <label class="pay off">
            <span class="pay-body">
                <span class="pay-title">Transfer virtual account</span>
                <span class="pay-sub">BCA, Mandiri, BNI, BRI</span>
            </span>
            <em class="soon">Segera hadir</em>
            <input type="radio" name="payment" value="va" disabled>
        </label>

        <label class="pay off">
            <span class="pay-body">
                <span class="pay-title">Gerai Indomaret dan Alfamart</span>
                <span class="pay-sub">Bayar tunai di kasir</span>
            </span>
            <em class="soon">Segera hadir</em>
            <input type="radio" name="payment" value="gerai" disabled>
        </label>

        <div class="qr" id="qr-panel" hidden>
            <img src="{{ asset('images/qris-simulasi.png') }}" alt="Kode QR contoh untuk simulasi pembayaran">
            <div>
                <b>Pindai dengan DANA, GoPay, atau aplikasi pembayaran lain</b>
                <p class="mut" style="margin:6px 0">Ini kode QR contoh dan tidak dapat dipakai membayar. Setelah memindai, klik "Saya sudah membayar" untuk menyelesaikan pesanan.</p>
                <b>Total Rp {{ number_format($cart['total'], 0, ',', '.') }}</b>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="err">{{ $errors->first() }}</div>
    @endif

    <button class="btn">Bayar (simulasi)</button>
    <a class="btn o" href="{{ route('events.show', $event) }}">Ubah pilihan</a>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var qr = document.getElementById('qr-panel');
        var form = qr.closest('form');
        var btn = form.querySelector('button[type="submit"], button:not([type])');
        var qrShown = false;

        form.addEventListener('submit', function (e) {
            if (qrShown) return;               // klik kedua: lanjut kirim ke server
            e.preventDefault();                // klik pertama: tampilkan QR dulu
            if (!form.reportValidity()) return;
            qr.hidden = false;
            qrShown = true;
            btn.textContent = 'Saya sudah membayar';
            qr.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });
</script>
@endsection