@extends('layouts.app')

@section('content')

<div class="container my-5">

    <h1 class="mb-4">Админ панель</h1>

    {{-- УСПЕШНЫЕ СООБЩЕНИЯ --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- ТОВАРЫ --}}
    <div class="card mb-5">
        <div class="card-header">
            <h4 class="mb-0">Товары</h4>
        </div>

        <div class="card-body">

            {{-- ДОБАВИТЬ ТОВАР --}}
            <form action="{{ route('admin.products.store') }}" method="POST" class="row g-3 mb-4">
                @csrf

                <div class="col-md-3">
                    <input type="text" name="title" class="form-control" placeholder="Название" required>
                </div>

                <div class="col-md-2">
                    <input type="number" name="price" class="form-control" placeholder="Цена" required>
                </div>

                <div class="col-md-2">
                    <input type="number" name="stock" class="form-control" placeholder="Склад" required>
                </div>

                <div class="col-md-3">
                    <input type="text" name="image_path" class="form-control" placeholder="Путь к картинке">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        Добавить
                    </button>
                </div>

            </form>


            {{-- СПИСОК ТОВАРОВ --}}
            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Цена</th>
                        <th>Склад</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>

                @foreach($products as $product)

                    <tr>

                        <td>{{ $product->id }}</td>

                        <td>{{ $product->title }}</td>

                        <td>{{ $product->price }} ₽</td>

                        <td>{{ $product->stock }}</td>

                        <td class="d-flex gap-2">

                            {{-- УДАЛИТЬ --}}
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-danger">
                                    Удалить
                                </button>
                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>
    </div>



    {{-- ЗАКАЗЫ --}}
    <div class="card">

        <div class="card-header">
            <h4 class="mb-0">Заказы</h4>
        </div>

        <div class="card-body">

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>

                @foreach($orders as $order)

                    <tr>

                        <td>#{{ $order->id }}</td>

                        <td>{{ $order->user->email }}</td>

                        <td>{{ $order->status }}</td>

                        <td>{{ $order->created_at->format('d.m.Y') }}</td>

                        <td>

                            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                                @csrf

                                <select name="status" class="form-select form-select-sm">
                                    <option value="new">new</option>
                                    <option value="confirmed">confirmed</option>
                                    <option value="cancelled">cancelled</option>
                                </select>

                                <button class="btn btn-sm btn-primary mt-1">
                                    Сохранить
                                </button>

                            </form>

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection