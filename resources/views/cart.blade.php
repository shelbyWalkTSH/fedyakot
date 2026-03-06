@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h1 class="mb-4">Корзина</h1>

    @if($cart && $cart->items->count())

        @php
            $total = $cart->items->sum(function($item) {
                return $item->quantity * $item->unit_price;
            });
        @endphp

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart->items as $item)
                        <tr>
                            <td class="d-flex align-items-center gap-3">
                                <img src="{{ asset($item->product->image_path) }}"
                                     width="100"
                                     style="height:100px; object-fit:cover;"
                                     class="rounded">

                                <div>
                                    <h6 class="mb-1">
                                        {{ $item->product->title }}
                                    </h6>
                                </div>
                            </td>

                            <td>
                                {{ number_format($item->unit_price, 2, ',', ' ') }} ₽
                            </td>

                            <td>
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex">
                                    @csrf
                                    <input type="number"
                                           name="quantity"
                                           value="{{ $item->quantity }}"
                                           min="1"
                                           class="form-control form-control-sm me-2"
                                           style="width:80px;">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        Обновить
                                    </button>
                                </form>
                            </td>

                            <td>
                                {{ number_format($item->unit_price * $item->quantity, 2, ',', ' ') }} ₽
                            </td>

                            <td>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Удалить
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ИТОГ --}}
        <div class="text-end mt-4">
            <h4>
                Итого:
                {{ number_format($total, 2, ',', ' ') }} ₽
            </h4>
        </div>

        <form action="{{ route('cart.clear') }}" method="POST" class="text-end mt-3">
            @csrf
            <button class="btn btn-outline-danger">
                Очистить корзину
            </button>
        </form>

        {{-- ✅ ИСПРАВЛЕНО --}}
        <div class="text-end mt-3">
            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success">
                    Заказать
                </button>
            </form>
        </div>

    @else
        <p>Корзина пуста.</p>
    @endif
</div>
@endsection