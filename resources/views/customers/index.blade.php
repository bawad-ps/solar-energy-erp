@extends('layouts.app')
@section('title', 'العملاء')
@section('content')
    <div class="card">
        <table>
            <thead>
            <tr><th>الاسم</th><th>النوع</th><th>المشاريع</th><th>إجمالي المدفوعات</th><th></th></tr>
            </thead>
            <tbody>
            @foreach($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}<br><small>{{ $customer->email }}</small></td>
                    <td>{{ $customer->type }}</td>
                    <td>{{ $customer->projects_count }}</td>
                    <td>${{ number_format($customer->total_revenue, 2) }}</td>
                    <td><a href="{{ route('customers.show', $customer) }}">ملف العميل</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $customers->links() }}
    </div>
@endsection
