@extends('layout.app')

@section('title', 'Detail')

@section('content')

<div style="
    width:400px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:20px;
    text-align:center;
    ">

    <img src="{{ asset('image/' . $product->image) }}"
         alt="{{ $product->name }}"
         style="width:100%;border-radius:15px;">

    <br><br>

    <h2>{{ $product->name }}</h2>

    <br>

    <p>
        {{ $product->description }}
    </p>

    <br>

    <h3>
        Rp {{ number_format($product->price, 0, ',', '.') }}
    </h3>

    <br>

    <form action="{{ route('cart.tambah') }}" method="POST">
        @csrf

        <input type="hidden" name="product_id" value="{{ $product->id }}">

        <button class="btn">
            ORDER NOW
        </button>
    </form>

</div>

@endsection
