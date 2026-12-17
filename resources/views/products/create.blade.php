@extends('lyouts.app')

@section('title', 'เพิ่มสินค้า')

@section('content')

    <div class="page-heading">
        <div>
            <p class="eyebrow">02 // NEW RECORD</p>
            <h1>เพิ่มสินค้า</h1>
            <p class="page-description">กรอกรายละเอียดเพื่อเพิ่มข้อมูลเข้าสู่ระบบ</p>
        </div>
    </div>

    @if ($errors->any())
        <ul class="bios-alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form class="product-form" action="{{ route('products.store') }}" method="POST">
        @csrf
        <label class="form-field" for="name">
            ชื่อสินค้า
            <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        </label>

        <label class="form-field" for="price">
            ราคา
            <input id="price" type="number" name="price" value="{{ old('price') }}" required>
        </label>

        <label class="form-field" for="desc">
            รายละเอียด
            <textarea id="desc" name="desc" rows="4" required>{{ old('desc') }}</textarea>
        </label>

        <label class="form-field" for="image">
            URL ภาพสินค้า
            <input
                id="image"
                type="url"
                name="image"
                value="{{ old('image') }}"
                placeholder="https://example.com/image.jpg"
                required
            >
        </label>

        <div class="form-actions">
            <button type="submit">บันทึกข้อมูล</button>
            <a class="bios-button bios-button-secondary" href="{{ route('products.index') }}">ยกเลิก</a>
        </div>
    </form>
@endsection
