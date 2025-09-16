@extends('layouts.app')
@section('content')
  <div class="card"><h2>تعديل دواء</h2></div>
  <div class="card">
    <form method="POST" action="{{ route('products.update',$product) }}">@csrf @method('PUT')
      <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1rem">
        <label>SKU<input type="text" name="sku" value="{{ $product->sku }}" required></label>
        <label>الاسم<input type="text" name="name" value="{{ $product->name }}" required></label>
        <label>الشكل<input type="text" name="form" value="{{ $product->form }}"></label>
        <label>العيار<input type="text" name="strength" value="{{ $product->strength }}"></label>
        <label>الوحدة<input type="text" name="unit" value="{{ $product->unit }}"></label>
        <label>حد إعادة الطلب<input type="number" name="reorder_level" value="{{ $product->reorder_level }}"></label>
        <label>خاضع للضريبة؟ <input type="checkbox" name="taxable" value="1" @checked($product->taxable)></label>
        <label>الشركة المصنعة
          <select name="manufacturer_id">
            <option value="">—</option>
            @foreach($manufacturers as $m)<option value="{{ $m->id }}" @selected($product->manufacturer_id==$m->id)>{{ $m->name }}</option>@endforeach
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
