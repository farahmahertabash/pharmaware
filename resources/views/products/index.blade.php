@extends('layouts.app')
@section('content')
  <div class="card" style="display:flex;justify-content:space-between;align-items:center">
    <h2>الأدوية</h2>
    <a class="btn" href="{{ route('products.create') }}">إضافة دواء</a>
  </div>
  <div class="card">
    <table class="table">
      <thead><tr><th>SKU</th><th>الاسم</th><th>الشكل</th><th>الشركة</th><th></th></tr></thead>
      <tbody>
        @foreach($products as $p)
          <tr>
            <td>{{ $p->sku }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->form }}</td>
            <td>{{ $p->manufacturer->name ?? '—' }}</td>
            <td>
              <a class="btn btn-light" href="{{ route('products.edit',$p) }}">تعديل</a>
              <form method="POST" action="{{ route('products.destroy',$p) }}" style="display:inline-block">@csrf @method('DELETE')
                <button class="btn btn-light" onclick="return confirm('حذف؟')">حذف</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
    {{ $products->links() }}
  </div>
@endsection
