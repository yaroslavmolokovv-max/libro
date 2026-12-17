<aside class="admin-side">
  <div class="brand">
    <span class="libro-logo"><i class="bi bi-book"></i></span>
    <div><b>Libro</b><small>Панель управления</small></div>
  </div>
  <div class="grp">Библиотека</div>
  <a href="{{ route('admin.dashboard') }}" class="item {{ request()->routeIs('admin.dashboard')?'active':'' }}">
    <i class="bi bi-grid-3x3-gap"></i> Дашборд
  </a>
  <a href="{{ route('admin.books') }}" class="item {{ request()->routeIs('admin.books*')?'active':'' }}">
    <i class="bi bi-book"></i> Книги
  </a>
  <a href="{{ route('admin.users') }}" class="item {{ request()->routeIs('admin.users*')?'active':'' }}">
    <i class="bi bi-people"></i> Читатели
  </a>
  <a href="{{ route('admin.reservations') }}" class="item {{ request()->routeIs('admin.reservations*')?'active':'' }}">
    <i class="bi bi-clipboard-data"></i> Заявки
  </a>
  <div class="spacer"></div>
  <a href="{{ route('home') }}" class="item"><i class="bi bi-arrow-right"></i> На сайт библиотеки</a>
</aside>