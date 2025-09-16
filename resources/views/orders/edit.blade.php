@extends('layouts.app')
@section('content')
  <div class="card"><h2>إدارة الطلب #{{ $order->id }} ({{ $order->branch->name }})</h2></div>
  <div class="card">
    <form method="POST" action="{{ route('orders.update',$order) }}">@csrf @method('PUT')
      <table class="table">
        <thead><tr><th>الصنف</th><th>المطلوب</th><th>المعتمد</th></tr></thead>
        <tbody>
          @foreach($order->items as $i)
            <tr>
              <td>{{ $i->product->name }}</td>
              <td>{{ $i->qty_requested }}</td>
              <td><input type="number" name="items[{{$loop->index}}][qty_approved]" value="{{ $i->qty_approved }}" min="0">
                <input type="hidden" name="items[{{$loop->index}}][id]" value="{{ $i->id }}">
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
      <label>الحالة
        <select name="status">
          <option value="pending" @selected($order->status==='pending')>معلّق</option>
          <option value="approved" @selected($order->status==='approved')>موافق عليه</option>
          <option value="rejected" @selected($order->status==='rejected')>مرفوض</option>
          <option value="fulfilled" @selected($order->status==='fulfilled')>تمّ التنفيذ</option>
        </select>
      </label>
      <div style="margin-top:1rem">
        <button class="btn">حفظ</button>
        <a class="btn btn-light" href="{{ route('orders.index') }}">رجوع</a>
      </div>
    </form>
  </div>
@endsection
