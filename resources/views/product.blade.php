@extends('layouts.app')

@section('content')

<div class="product-page">

    <img src="{{ asset($product->image_path) }}" class="img-fluid">

    <div class="product-info">
        <h1>{{ $product->title }}</h1>
        <p>{{ $product->description }}</p>
        <h2>{{ $product->price }} ₽</h2>

        <form method="POST" action="{{ route('cart.add', $product) }}">
            @csrf
            <button type="submit" class="btn">Добавить в корзину</button>
        </form>
    </div>

</div>

@endsection