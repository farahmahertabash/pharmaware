@extends('layouts.app')
@section('content')
  <div class="card"><h2>إنشاء طلب للمستودع الرئيسي</h2></div>
  <div class="card">
    <form method="POST" action="{{ route('orders.store') }}">@csrf
      <div id="items">
        <div class="row" style="display:grid;grid-template-columns:2fr 2fr 1fr;gap:.5rem;margin-bottom:.5rem">
          <select name="items[0][product_id]" required>
            @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
          </select>
          <input type="number" name="items[0][qty_requested]" placeholder="الكمية" min="1" value="1" required>
          <button type="button" class="btn btn-light" onclick="addRow()">+</button>
        </div>
      </div>
      <textarea name="notes" placeholder="ملاحظات" style="width:100%;height:80px"></textarea>
      <div style="margin-top:1rem"><button class="btn">إرسال الطلب</button></div>
    </form>
  </div>
  <script>
    let idx=1;
    function addRow(){
      const wrap=document.getElementById('items');
      const row=document.createElement('div');
      row.className='row';
      row.style.cssText='display:grid;grid-template-columns:2fr 2fr 1fr;gap:.5rem;margin-bottom:.5rem';
      row.innerHTML=`
        <select name="items[${idx}][product_id]" required>
          @foreach($products as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach
        </select>
        <input type="number" name="items[${idx}][qty_requested]" placeholder="الكمية" min="1" value="1" required>
        <button type="button" class="btn btn-light" onclick="this.parentElement.remove()">-</button>
      `;
      wrap.appendChild(row);
      idx++;
    }
  </script>
@endsection
