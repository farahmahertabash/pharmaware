@extends('layouts.app')
@section('content')
  <div class="card">
    <h2>فاتورة {{ $sale->invoice_no }}</h2>
    <div class="muted">الفرع: {{ $sale->branch->name }} | البائع: {{ $sale->user->name }} | التاريخ: {{ $sale->created_at }}</div>
  </div>
  <div class="card">
    <table class="table">
      <thead><tr><th>الصنف</th><th>الكمية</th><th>السعر</th><th>الإجمالي</th></tr></thead>
      <tbody>
        @foreach($sale->items as $i)
          <tr>
            <td>{{ $i->product->name }}</td>
            <td>{{ $i->qty }}</td>
            <td>{{ number_format($i->unit_price,2) }}</td>
            <td>{{ number_format($i->line_total,2) }}</td>
          </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr><th colspan="3" style="text-align:left">الإجمالي</th><th>{{ number_format($sale->total,2) }}</th></tr>
      </tfoot>
    </table>
  </div>
@endsection
