<div class="admin-top">
  <div class="crumb">
    @yield('crumb','Управление')
  </div>
  <div class="dropdown">
    <a class="admin-user dropdown-toggle" href="#" data-bs-toggle="dropdown">
      <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
    </a>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><a class="dropdown-item" href="{{ route('account.reservations') }}">Мой кабинет</a></li>
      <li><hr class="dropdown-divider"></li>
      <li>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button class="dropdown-item" type="submit">Выйти</button>
        </form>
      </li>
    </ul>
  </div>
</div>