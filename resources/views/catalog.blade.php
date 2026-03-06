@extends('layouts.app')

@section('content')
<form method="GET" action="{{ route('catalog') }}" class="row mb-4">

    <div class="col-md-3">
        <input type="number"
               name="min_price"
               value="{{ request('min_price') }}"
               class="form-control"
               placeholder="Цена от">
    </div>

    <div class="col-md-3">
        <input type="number"
               name="max_price"
               value="{{ request('max_price') }}"
               class="form-control"
               placeholder="Цена до">
    </div>

    <div class="col-md-3">
        <select name="sort" class="form-select">
            <option value="">Сортировка</option>
            <option value="price_asc" {{ request('sort')=='price_asc'?'selected':'' }}>
                Цена по возрастанию
            </option>
            <option value="price_desc" {{ request('sort')=='price_desc'?'selected':'' }}>
                Цена по убыванию
            </option>
        </select>
    </div>

    <div class="col-md-3">
        <button type="submit" class="btn btn-danger w-100">
            Применить
        </button>
    </div>

</form>

<h1 style="text-align:center;">Каталог тренажёров</h1>

<div class="products">
    @foreach($products as $product)
        <div class="product-card">
            <img src="{{ asset($product->image_path) }}" 
     class="card-img-top" 
     style="height:220px; object-fit:cover;">
            <h3>{{ $product->title }}</h3>
            <p>{{ $product->price }} ₽</p>
            <a href="/product/{{ $product->id }}" class="btn">Подробнее</a>
        </div>
    @endforeach
</div>

@endsection