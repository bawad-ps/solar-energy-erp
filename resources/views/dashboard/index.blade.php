@extends('layouts.app')
@section('title', 'لوحة التحكم')
@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div style="color:var(--text2)">إجمالي الكيلوواط</div>
            <div class="stat-value">{{ number_format($totalKwInstalled, 1) }} kW</div>
        </div>
        <div class="stat-card">
            <div style="color:var(--text2)">الإيرادات المحصلة</div>
            <div class="stat-value">${{ number_format($paidRevenue, 2) }}</div>
        </div>
        <div class="stat-card">
            <div style="color:var(--text2)">المشاريع النشطة</div>
            <div class="stat-value">{{ $activeProjects }}</div>
        </div>
        <div class="stat-card">
            <div style="color:var(--text2)">فواتير متأخرة</div>
            <div class="stat-value" style="color:var(--red)">{{ $overdueInvoices }}</div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 2fr 1fr; gap: 20px;">
        <div class="card">
            <h3>سير العمل (Pipeline)</h3>
            <table>
                <thead>
                <tr><th>المشروع</th><th>العميل</th><th>القدرة</th><th>الحالة</th></tr>
                </thead>
                <tbody>
                @foreach($pipeline as $project)
                    <tr>
                        <td>{{ $project->title }}</td>
                        <td>{{ $project->customer->name ?? '—' }}</td>
                        <td>{{ $project->estimated_kw }} kW</td>
                        <td><span class="badge">{{ $project->status }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card">
            <h3>تنبيهات المخزن</h3>
            <p>الأصناف المنخفضة: <strong style="color:var(--red)">{{ $lowStockItems }}</strong></p>
            @foreach($inventoryByCategory as $cat => $count)
                <div style="display:flex; justify-content:space-between; margin-bottom:5px; font-size:13px;">
                    <span>{{ $cat }}</span>
                    <span>{{ $count }} وحدة</span>
                </div>
            @endforeach
        </div>
    </div>
@endsection
