@extends('layouts.app')
@section('content')
  <div class="card" style="display:flex;justify-content:space-between;align-items:center">
    <h2>الحضور</h2>
    <a class="btn" href="{{ route('attendance.create') }}">تسجيل حضوري</a>
  </div>
  <div class="card">
    <table class="table">
      <thead><tr><th>الموظف</th><th>الفرع</th><th>التاريخ</th><th>الحالة</th><th>ملاحظة</th></tr></thead>
      <tbody>
        @foreach($records as $r)
          <tr>
            <td>{{ $r->user->name }}</td>
            <td>{{ $r->branch->name ?? '—' }}</td>
            <td>{{ $r->date->format('Y-m-d') }}</td>
            <td>{{ $r->status }}</td>
            <td>{{ $r->note }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $records->links() }}
  </div>
@endsection
