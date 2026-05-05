@extends('layouts.app')
@section('title', 'الفواتير')
@section('content')
    <div class="stats-grid">
        <div class="stat-card" style="border-bottom-color:var(--red)">
            <div style="color:var(--text2)">مبالغ معلقة</div>
            <div class="stat-value">${{ number_format($totalOutstanding, 2) }}</div>
        </div>
        <div class="stat-card" style="border-bottom-color:var(--green)">
            <div style="color:var(--text2)">تم تحصيله (هذا العام)</div>
            <div class="stat-value">${{ number_format($totalPaid, 2) }}</div>
        </div>
        <div class="stat-card">
            <div style="color:var(--text2)">فواتير متأخرة</div>
            <div class="stat-value">{{ $overdueCount }}</div>
        </div>
    </div>

    <div class="card">
        <table>
            <thead>
            <tr><th>رقم الفاتورة</th><th>العميل</th><th>المبلغ</th><th>الحالة</th><th>تاريخ الاستحقاق</th><th></th></tr>
            </thead>
            <tbody>
            @foreach($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->customer->name ?? '—' }}</td>
                    <td>${{ number_format($invoice->total_amount, 2) }}</td>
                    <td><span class="badge status-{{ $invoice->status }}">{{ $invoice->status }}</span></td>
                    <td>{{ $invoice->due_date }}</td>
                    <td><a href="{{ route('invoices.show', $invoice) }}">عرض</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
