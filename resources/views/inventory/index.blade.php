@extends('layouts.app')
@section('title', 'المخزن')
@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div style="color:var(--text2)">قيمة المخزون الإجمالية</div>
            <div class="stat-value">${{ number_format($totalValue, 2) }}</div>
        </div>
        <div class="stat-card" style="border-bottom-color:var(--red)">
            <div style="color:var(--text2)">تنبيهات نقص المخزون</div>
            <div class="stat-value">{{ $lowStockCount }}</div>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr><th>المنتج</th><th>الفئة</th><th>الكمية</th><th>السعر</th><th>القيمة الإجمالية</th><th></th></tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr>
                    <td><strong>{{ $product->name }}</strong><br><small>{{ $product->sku }}</small></td>
                    <td>{{ $product->category }}</td>
                    <td style="{{ $product->stock_quantity <= 5 ? 'color:var(--red); font-weight:bold' : '' }}">
                        {{ $product->stock_quantity }}
                    </td>
                    <td>${{ number_format($product->price, 2) }}</td>
                    <td>${{ number_format($product->stock_quantity * $product->price, 2) }}</td>
                    <td><a href="{{ route('inventory.edit', $product) }}">تعديل</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
