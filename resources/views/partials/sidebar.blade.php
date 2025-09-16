<aside>
  <div class="card">
    <div class="muted">مرحباً، {{ auth()->user()->name }}</div>
    <h3 style="margin:.2rem 0 1rem">لوحة التحكم</h3>
    <nav>
      <ul style="list-style:none;padding:0;display:flex;flex-direction:column;gap:.5rem">
        <li><a href="{{ route('dashboard') }}" class="btn btn-light">Dashboard</a></li>
        <li><a href="{{ route('products.index') }}" class="btn btn-light">Products</a></li>
        <li><a href="{{ route('orders.index') }}" class="btn btn-light">Orders</a></li>
        <li><a href="{{ route('sales.index') }}" class="btn btn-light">Sales (POS)</a></li>
        <li><a href="{{ route('attendance.index') }}" class="btn btn-light">Attendance</a></li>
      </ul>
    </nav>
    <form method="POST" action="{{ route('logout') }}" style="margin-top:1rem">
      @csrf
      <button class="btn" type="submit">تسجيل الخروج</button>
    </form>
  </div>
</aside>
