@extends('layouts.app')

@section('content')
  <div class="card">
    <h2>الإحصائيات العامة</h2>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-top:1rem">
      <div class="card"><div class="muted">المنتجات</div><div style="font-size:2rem">{{ $totalProducts }}</div></div>
      <div class="card"><div class="muted">الطلبات</div><div style="font-size:2rem">{{ $totalOrders }}</div></div>
      <div class="card"><div class="muted">إجمالي المبيعات</div><div style="font-size:2rem">{{ number_format($totalSales,2) }}</div></div>
    </div>
  </div>

  <div class="card">
    <h3>أصناف منخفضة المخزون</h3>
    <table class="table">
      <thead><tr><th>الصنف</th><th>الكمية</th></tr></thead>
      <tbody>
        @forelse($lowStock as $row)
          <tr><td>{{ $row->product->name ?? '—' }}</td><td>{{ $row->qty }}</td></tr>
        @empty
          <tr><td colspan="2">لا يوجد عناصر منخفضة المخزون حالياً</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection
