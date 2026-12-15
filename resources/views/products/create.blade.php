@extends('lyouts.app')

@section('title', 'Create Product')

@section('content')

    <h1>Create Product</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <label for="name">ชื่อสินค้า:</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required>

        <br>

        <label for="price">ราคา:</label>
        <input id="price" type="number" name="price" value="{{ old('price') }}" required>

        <br>

        <label for="desc">รายละเอียด:</label>
        <textarea id="desc" name="desc" rows="4" cols="50" required>{{ old('desc') }}</textarea>

        <br>

        <label for="image">ลิ้งภาพ:</label>
        <input
            id="image"
            type="url"
            name="image"
            value="{{ old('image') }}"
            placeholder="https://example.com/image.jpg"
            required
        >

        <br>

        <button type="submit">บันทึก</button>
    </form>


@endsection
