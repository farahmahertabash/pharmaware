@extends('layouts.app')
@section('content')
  <div class="card" style="display:flex;justify-content:space-between;align-items:center">
    <h2>المبيعات</h2>
    <a class="btn" href="{{ route('sales.create') }}">إنشاء فاتورة</a>
  </div>
  <div class="card">
    <table class="table">
      <thead><tr><th>رقم الفاتورة</th><th>الفرع</th><th>المُنشئ</th><th>الإجمالي</th><th>التاريخ</th><th></th></tr></thead>
      <tbody>
        @foreach($sales as $s)
        <tr>
          <td>{{ $s->invoice_no }}</td>
          <td>{{ $s->branch->name }}</td>
          <td>{{ $s->user->name }}</td>
          <td>{{ number_format($s->total,2) }}</td>
          <td>{{ $s->created_at }}</td>
          <td><a class="btn btn-light" href="{{ route('sales.show',$s) }}">عرض</a></td>
        </tr>
        @endforeach
      </tbody>
    </table>
    {{ $sales->links() }}
  </div>
@endsection
