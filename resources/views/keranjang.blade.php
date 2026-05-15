@extends('layout.app')

@section('title', 'Keranjang')

@section('content')

<div class="title">KERANJANG</div>

<br><br>

<div style="width:500px;margin:auto;background:white;padding:20px;border-radius:20px;">

    @if(count($cart) == 0)

        <p style="text-align:center;">
            Keranjang masih kosong
        </p>

    @else

        @foreach($cart as $item)

        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">

            <div style="display:flex;gap:10px;">

                <img src="{{ asset('image/' . $item['image']) }}"
                     style="width:70px;height:70px;border-radius:10px;">

                <div>
                    <b>{{ $item['name'] }}</b>

                    <p>
                        Rp {{ number_format($item['price'],0,',','.') }}
                    </p>
                </div>

            </div>

            <div style="display:flex;align-items:center;gap:5px;">

                <form action="{{ route('cart.update') }}" method="POST">
                    @csrf

                    <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                    <input type="hidden" name="action" value="kurang">

                    <button>-</button>
                </form>

                <span>{{ $item['quantity'] }}</span>

                <form action="{{ route('cart.update') }}" method="POST">
                    @csrf

                    <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                    <input type="hidden" name="action" value="tambah">

                    <button>+</button>
                </form>

            </div>

        </div>

        @endforeach

        <hr><br>

        <h3>
            Total : Rp {{ number_format($total,0,',','.') }}
        </h3>

        <br>

        <a href="{{ route('checkout') }}">
            <button class="btn">
                CHECKOUT
            </button>
        </a>

    @endif

</div>

@endsection
