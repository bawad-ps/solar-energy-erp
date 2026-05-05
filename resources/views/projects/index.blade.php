@extends('layouts.app')
@section('title', 'المشاريع')
@section('content')
    <div class="card">
        <form method="GET" action="{{ route('projects.index') }}" style="display:flex; gap:10px; margin-bottom:20px;">
            <input type="text" name="search" placeholder="بحث..." value="{{ request('search') }}" style="padding:8px; border:1px solid var(--border); border-radius:5px; flex:1;">
            <select name="status" style="padding:8px; border:1px solid var(--border); border-radius:5px;">
                <option value="">كل الحالات</option>
                @foreach($statusList as $key => $label)
                    <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" style="background:var(--sun); color:white; border:none; padding:8px 20px; border-radius:5px;">فلترة</button>
        </form>

        <table>
            <thead>
            <tr><th>المشروع</th><th>العميل</th><th>القدرة (kW)</th><th>المبلغ المفوتر</th><th>الحالة</th><th></th></tr>
            </thead>
            <tbody>
            @foreach($projects as $project)
                <tr>
                    <td><strong>{{ $project->title }}</strong></td>
                    <td>{{ $project->customer->name ?? '—' }}</td>
                    <td>{{ $project->estimated_kw }}</td>
                    <td>${{ number_format($project->total_invoiced, 2) }}</td>
                    <td><span class="badge status-{{ $project->status }}">{{ $project->status }}</span></td>
                    <td><a href="{{ route('projects.show', $project) }}">عرض</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div style="margin-top:15px;">{{ $projects->links() }}</div>
    </div>
@endsection
