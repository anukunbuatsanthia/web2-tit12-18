@extends('lyouts.app')

@section('title', 'แก้ไขสินค้า')

@section('content')

    <div class="page-heading">
        <div>
            <p class="eyebrow">03 // EDIT RECORD #{{ str_pad((string) $products->id, 4, '0', STR_PAD_LEFT) }}</p>
            <h1>แก้ไขสินค้า</h1>
            <p class="page-description">ปรับปรุงข้อมูลแล้วบันทึกกลับเข้าสู่ระบบ</p>
        </div>
    </div>

    @if ($errors->any())
        <ul class="bios-alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form class="product-form" action="{{ route('products.update', $products) }}" method="POST">
        @csrf
        @method('PUT')

        <label class="form-field" for="name">
            ชื่อสินค้า
            <input id="name" type="text" name="name" value="{{ old('name', $products->name) }}" required>
        </label>

        <label class="form-field" for="price">
            ราคา
            <input id="price" type="number" name="price" value="{{ old('price', $products->price) }}" required>
        </label>

        <label class="form-field" for="desc">
            รายละเอียด
            <textarea id="desc" name="desc" rows="4" required>{{ old('desc', $products->desc) }}</textarea>
        </label>

        <label class="form-field" for="image">
            URL ภาพสินค้า
            <input
                id="image"
                type="url"
                name="image"
                value="{{ old('image', $products->image) }}"
                placeholder="https://example.com/image.jpg"
                required
            >
        </label>

        <div class="form-actions">
            <button type="submit">บันทึกการแก้ไข</button>
            <a class="bios-button bios-button-secondary" href="{{ route('products.index') }}">ยกเลิก</a>
        </div>
    </form>
@endsection
