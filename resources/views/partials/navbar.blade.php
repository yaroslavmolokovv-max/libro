<nav class="libro-nav">
  <div class="container d-flex align-items-center justify-content-between">
    <a href="{{ route('home') }}" class="libro-brand">
      <span class="libro-logo"><i class="bi bi-book"></i></span> Libro
    </a>

    <form action="{{ route('catalog') }}" method="GET" class="libro-search input-group d-none d-md-flex">
      <span class="input-group-text"><i class="bi bi-search"></i></span>
      <input type="text" name="q" class="form-control" placeholder="Поиск по названию, автору, ISBN" value="{{ request('q') }}">
    </form>

    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('catalog') }}" class="nav-link">Каталог</a>
      <a href="#" class="nav-link">О библиотеке</a>
      @auth
        <a href="{{ route('cart') }}" class="btn-cart position-relative">
          <i class="bi bi-bag"></i>
          @php $c = auth()->user()->cartItems()->count(); @endphp
          @if($c)<span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle" style="font-size:.65rem">{{ $c }}</span>@endif
        </a>
        <div class="dropdown">
          <a class="btn-login dropdown-toggle" href="#" data-bs-toggle="dropdown">
            {{ auth()->user()->name }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('account.reservations') }}">Мой кабинет</a></li>
            @if(in_array(auth()->user()->role,['admin','librarian']))
              <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">Панель управления</a></li>
            @endif
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="dropdown-item" type="submit">Выйти</button>
              </form>
            </li>
          </ul>
        </div>
      @else
        <a href="{{ route('login') }}" class="btn-login">Войти</a>
      @endauth
    </div>
  </div>
</nav>