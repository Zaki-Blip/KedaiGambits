@extends('layout.app')

@section('title', 'Checkout')

@section('content')

<div style="
width:500px;
margin:auto;
background:white;
padding:40px;
border-radius:20px;
">

    <h2 style="text-align:center;">CONFIRM ORDER</h2>

    <br><br>

    @if(empty($cart) || count($cart) == 0)
        <p style="text-align:center;">Keranjang belanja kosong</p>
        <br>
        <a href="{{ route('home') }}">
            <button class="btn">KEMBALI BELANJA</button>
        </a>
    @else

        <h3>Ringkasan Pesanan:</h3>
        <br>

        @foreach($cart as $item)
        <div style="display:flex;justify-content:space-between;margin-bottom:10px;">
            <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
            <span>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
        </div>
        @endforeach

        <hr><br>

        <h3>Total: Rp {{ number_format($total, 0, ',', '.') }}</h3>

        <br>

        <form action="{{ route('checkout.proses') }}" method="POST">
            @csrf
            <button type="submit" class="btn" style="width:100%;">
                KONFIRMASI ORDER
            </button>
        </form>

    @endif

</div>

@endsection
