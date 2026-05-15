@extends('layout.app')

@section('title', 'Keranjang')

@section('content')

<div class="title">KERANJANG</div>

<br><br>

<div style="width:500px;margin:auto;background:white;padding:20px;border-radius:20px;">

    @for($i = 1; $i <= 3; $i++)

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">

        <div style="display:flex;gap:10px;">
            <img src="{{ asset('image/miyam.jpg') }}"
                 style="width:70px;height:70px;border-radius:10px;">

            <div>
                <b>MIE AYAM</b>
                <p>Rp 15.000</p>
            </div>
        </div>

        <div>
            <button>-</button>
            1
            <button>+</button>
        </div>

    </div>

    @endfor

    <hr><br>

    <h3>Total : Rp 57.000</h3>

    <br>

    <a href="{{ route('checkout') }}">
        <button class="btn">
            CHECKOUT
        </button>
    </a>

</div>

@endsection
