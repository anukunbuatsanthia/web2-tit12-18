@extends('lyouts.app')

@section('title', 'Product List')

@section('content')

    @if (session('success'))
        <p role="status">{{ session('success') }}</p>
    @endif

    <table border="1">
        <tr>
            <th>รหัส</th>
            <th>ชื่อ</th>
            <th>ราคา</th>
            <th>รายละอียด</th>
            <th>ภาพ</th>
        </tr>
        @foreach ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->price }}</td>
            <td>{{ $p->desc }}</td>
            <td>
                @php
                    $imageUrl = \Illuminate\Support\Str::startsWith($p->image, ['http://', 'https://'])
                        ? $p->image
                        : asset('storage/' . $p->image);
                @endphp
                <img src="{{ $imageUrl }}" alt="{{ $p->name }}" width="200">
            </td>
        </tr>
        @endforeach
    </table>




@endsection
