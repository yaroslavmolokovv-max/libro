@extends('layouts.app')
@section('content')
<div class="breadcrumb-libro"><a href="{{ route('home') }}">Главная</a> <span class="sep">/</span> Личный кабинет</div>
<h1 class="page-title">Личный кабинет</h1>
<p class="page-sub">Управляйте бронированиями и следите за сроками возврата.</p>

<div class="row g-4">
  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-2">
        <div class="small text-muted px-3 pt-2">АККАУНТ</div>
        <a href="{{ route('account.reservations') }}" class="d-block px-3 py-2 rounded {{ request()->routeIs('account.reservations')?'bg-accent text-white':'' }}" style="{{ request()->routeIs('account.reservations')?'background:var(--accent);color:#fff':'' }}"><i class="bi bi-book"></i> Мои брони</a>
        <a href="{{ route('account.history') }}" class="d-block px-3 py-2 rounded"><i class="bi bi-clock-history"></i> История</a>
        <a href="{{ route('account.profile') }}" class="d-block px-3 py-2 rounded"><i class="bi bi-person"></i> Профиль</a>
        <hr>
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button class="btn btn-link text-danger w-100 text-start px-3"><i class="bi bi-box-arrow-right"></i> Выйти</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="serif mb-0">Мои брони</h2>
      <a href="{{ route('catalog') }}" class="text-muted small">Перейти в каталог <i class="bi bi-arrow-right"></i></a>
    </div>

    <div class="tbl">
      <table class="table mb-0">
        <thead><tr><th>№ заказа</th><th>Книга</th><th>Дата</th><th>Статус</th><th>Срок возврата</th></tr></thead>
        <tbody>
        @forelse($reservations as $r)
          <tr>
            <td><b>{{ $r->order_number }}</b></td>
            <td>{{ $r->book->title }}</td>
            <td>{{ $r->reserved_at?->format('d.m.Y') }}</td>
            <td><span class="status {{ $r->statusBadgeClass }}">{{ $r->statusLabel }}</span></td>
            <td>{{ $r->returned_at?->format('d.m.Y') ?? '—' }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted py-4">Нет бронирований</td></tr>
        @endforelse
        </tbody>
      </table>
      <div class="foot">Показано {{ $reservations->count() }} брони</div>
    </div>
  </div>
</div>
@endsection