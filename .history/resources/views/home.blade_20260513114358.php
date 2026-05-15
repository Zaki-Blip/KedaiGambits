@extends('layouts.app')

@section('title', 'Home')

@section('content')

<div class="title">MENU</div>

<br><br>

<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:20px;">

    @for($i = 1; $i <= 6; $i++)

    <div style="background:white;padding:10px;border-radius:15px;display:flex;justify-content:space-between;align-items:center;">

        <div style="display:flex;gap:10px;align-items:center;">
            <img src="{{ asset('image/miyam.jpg') }}"
                 alt="Bowl of mie ayam with chicken and noodles on a restaurant menu card in a warm inviting setting showing text MIE AYAM Rp 15.000"
                 style="width:70px;height:70px;border-radius:10px;">

            <div>
                <b>MIE AYAM</b>
                <p>Rp 15.000</p>
            </div>
        </div>

        <a href="{{ route('detail') }}">
            <button class="btn">+</button>
        </a>

    </div>

    @endfor

</div>

@endsection
