@extends('lyouts.app')

@section('title', 'Product List')

@section('content')

    @if (session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    <div class="page-heading">
        <div>
            <p class="eyebrow">01 // DATABASE BROWSER</p>
            <h1>รายการสินค้า</h1>
            <p class="page-description">ข้อมูลสินค้าในระบบ // PRODUCT REGISTRY</p>
        </div>
        <a class="bios-button" href="{{ route('products.create') }}">+ เพิ่มสินค้า</a>
    </div>

    <div class="table-wrap">
        <table class="bios-table">
            <thead>
                <tr>
                    <th>รหัส</th>
                    <th>ชื่อ</th>
                    <th>ราคา</th>
                    <th>รายละเอียด</th>
                    <th>ภาพ</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td class="product-id">{{ str_pad((string) $p->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="product-name">{{ $p->name }}</td>
                        <td class="product-price">{{ number_format($p->price) }}</td>
                        <td>{{ $p->desc }}</td>
                        <td>
                            <img class="product-image" src="{{ $p->image }}" alt="{{ $p->name }}" loading="lazy">
                        </td>
                        <td>
                            <div class="product-actions">
                                <a href="{{ route('products.edit', $p) }}">แก้ไข</a>
                                <form class="inline-form" action="{{ route('products.destroy', $p) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bios-button-danger" type="submit">ลบ</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty-state" colspan="6">ไม่มีข้อมูลสินค้า // NO RECORDS FOUND</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
