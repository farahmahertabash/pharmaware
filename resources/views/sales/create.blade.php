@extends('layouts.app')
@section('content')
  <div class="card"><h2>نقطة البيع — إنشاء فاتورة</h2></div>
  <div class="card">
    <form method="POST" action="{{ route('sales.store') }}">@csrf
      <div id="items"></div>
      <button type="button" class="btn btn-light" onclick="addRow()">إضافة صنف</button>
      <div style="margin-top:1rem"><button class="btn">حفظ الفاتورة</button></div>
    </form>
  </div>
  <script>
    let stocks = @json($stocks->map(fn($s)=>[
      'id'=>$s->id,
      'name'=>($s->product->name??'') + ' (Q:'+ $s->qty + ')'
    ]));
    let idx=0;
    function addRow(){
      const wrap=document.getElementById('items');
      const row=document.createElement('div');
      row.className='row';
      row.style.cssText='display:grid;grid-template-columns:3fr 1fr 1fr 40px;gap:.5rem;margin-bottom:.5rem';
      let options = stocks.map(s=>`<option value="${s.id}">${s.name}</option>`).join('');
      row.innerHTML=`
        <select name="items[${idx}][stock_id]">${options}</select>
        <input type="number" name="items[${idx}][qty]" min="1" value="1">
        <input type="number" step="0.01" name="items[${idx}][unit_price]" placeholder="السعر">
        <button type="button" class="btn btn-light" onclick="this.parentElement.remove()">-</button>
      `;
      wrap.appendChild(row);
      idx++;
    }
  </script>
@endsection
