@extends('layouts.app')
@section('content')
  <div class="card"><h2>تسجيل الحضور</h2></div>
  <div class="card">
    <form method="POST" action="{{ route('attendance.store') }}">@csrf
      <label>التاريخ <input type="date" name="date" value="{{ now()->format('Y-m-d') }}"></label>
      <label>الحالة
        <select name="status">
          <option value="present">حاضر</option>
          <option value="late">متأخر</option>
          <option value="absent">غائب</option>
        </select>
      </label>
      <label>ملاحظة <input type="text" name="note"></label>
      <div style="margin-top:1rem"><button class="btn">حفظ</button></div>
    </form>
  </div>
@endsection
