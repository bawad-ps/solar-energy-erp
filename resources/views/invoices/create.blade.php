@extends('layouts.app')
@section('title', 'إنشاء فاتورة')
@section('content')
    <div class="card" style="max-width: 800px; margin: auto;">
        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>المشروع المرتبط</label>
                <select name="project_id" class="form-control" required>
                    @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->title }} ({{ $project->customer->name }})</option>
                    @endforeach
                </select>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-top:15px;">
                <div class="form-group">
                    <label>المبلغ الإجمالي</label>
                    <input type="number" name="total_amount" step="0.01" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>تاريخ الاستحقاق</label>
                    <input type="date" name="due_date" class="form-control" required>
                </div>
            </div>
            <div style="margin-top: 20px;">
                <button type="submit" class="btn btn-primary">إصدار الفاتورة</button>
            </div>
        </form>
    </div>
@endsection
