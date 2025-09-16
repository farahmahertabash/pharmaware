@extends('layouts.app')
@section('content')
  <div class="card" style="display:flex;justify-content:space-between;align-items:center">
    <h2>الطلبات</h2>
    <a class="btn" href="{{ route('orders.create') }}">إنشاء طلب</a>
  </div>
  <div class="card">
    <table class="table">
      <thead><tr><th>#</th><th>الفرع</th><th>الحالة</th><th>أُنشئ</th><th></th></tr></thead>
      <tbody>
        @foreach($orders as $o)
          <tr>
            <td>{{ $o->id }}</td>
            <td>{{ $o->branch->name }}</td>
            <td>{{ $o->status }}</td>
            <td>{{ $o->created_at }}</td>
            <td><a class="btn btn-light" href="{{ route('orders.edit',$o) }}">إدارة</a></td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $orders->links() }}
  </div>
@endsection
