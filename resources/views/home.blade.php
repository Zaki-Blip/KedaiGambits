@extends('layout.app')

@section('title', 'Home')

@section('content')

<div class="title">MENU</div>

<br><br>

<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:20px;">

    @foreach($products as $product)

    <div style="background:white;padding:10px;border-radius:15px;display:flex;justify-content:space-between;align-items:center;">

        <div style="display:flex;gap:10px;align-items:center;">
            <img src="{{ asset('image/' . $product->image) }}"
                 alt="{{ $product->name }}"
                 style="width:70px;height:70px;border-radius:10px;">

            <div>
                <b>{{ $product->name }}</b>
                <p>Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
        </div>

        <a href="{{ route('detail', $product->id) }}">
            <button class="btn">DETAIL</button>
        </a>

    </div>

    @endforeach

</div>

@endsection
