@extends('layouts.app')
@section('content')
  <div class="card"><h2>إضافة دواء</h2></div>
  <div class="card">
    <form method="POST" action="{{ route('products.store') }}">@csrf
      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem">
        <label>SKU<input type="text" name="sku" required class="form-control"></label>
        <label>الاسم<input type="text" name="name" required></label>
        <label>الشكل<input type="text" name="form"></label>
        <label>العيار<input type="text" name="strength"></label>
        <label>الوحدة<input type="text" name="unit" value="box"></label>
        <label>حد إعادة الطلب<input type="number" name="reorder_level" value="5"></label>
        <label>خاضع للضريبة؟ <input type="checkbox" name="taxable" value="1"></label>
        <label>الشركة المصنعة
          <select name="manufacturer_id">
            <option value="">—</option>
            @foreach($manufacturers as $m)<option value="{{ $m->id }}">{{ $m->name }}</option>@endforeach
          </select>
        </label>
      </div>
      <div style="margin-top:1rem">
        <button class="btn">حفظ</button>
        <a class="btn btn-light" href="{{ route('products.index') }}">رجوع</a>
      </div>
    </form>
  </div>
@endsection
