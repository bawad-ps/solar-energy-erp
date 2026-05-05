@extends('layouts.app')
@section('title', 'مشروع جديد')
@section('content')
    <div class="card" style="max-width: 800px; margin: auto;">
        <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>عنوان المشروع</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>العميل</label>
                    <select name="customer_id" class="form-control" required>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>القدرة المقدرة (kW)</label>
                    <input type="number" name="estimated_kw" step="0.1" class="form-control">
                </div>
                <div class="form-group">
                    <label>تاريخ البدء</label>
                    <input type="date" name="start_date" class="form-control">
                </div>
            </div>
            <div class="form-group" style="margin-top: 15px;">
                <label>مخططات المشروع (رفع ملفات)</label>
                <input type="file" name="attachments[]" multiple class="form-control">
            </div>
            <div style="margin-top: 20px; text-align: left;">
                <button type="submit" class="btn btn-primary">حفظ المشروع</button>
            </div>
        </form>
    </div>
@endsection
