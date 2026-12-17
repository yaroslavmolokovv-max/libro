@extends('layouts.app')
@section('content')
<div class="breadcrumb-libro"><a href="{{ route('home') }}">Главная</a> <span class="sep">/</span> Личный кабинет <span class="sep">/</span> История</div>
<h1 class="page-title">Личный кабинет</h1>
<p class="page-sub">Просматривайте завершённые и отменённые заказы.</p>

<div class="row g-4">
  <div class="col-md-3">
    <div class="card">
      <div class="card-body p-2">
        <div class="small text-muted px-3 pt-2">АККАУНТ</div>
        <a href="{{ route('account.reservations') }}" class="d-block px-3 py-2 rounded"><i class="bi bi-book"></i> Мои брони</a>
        <a href="{{ route('account.history') }}" class="d-block px-3 py-2 rounded" style="background:var(--accent);color:#fff"><i class="bi bi-clock-history"></i> История</a>
        <a href="{{ route('account.profile') }}" class="d-block px-3 py-2 rounded"><i class="bi bi-person"></i> Профиль</a>
      </div>
    </div>
  </div>
  <div class="col-md-9">
    <h2 class="serif mb-3">История</h2>
    <div class="tbl">
      <table class="table mb-0">
        <thead><tr><th>№ заказа</th><th>Книги</th><th>Дата заказа</th><th>Дата возврата</th><th>Статус</th></tr></thead>
        <tbody>
        @forelse($history as $r)
          <tr>
            <td><b>{{ $r->order_number }}</b></td>
            <td>{{ $r->book->title }}</td>
            <td>{{ $r->reserved_at?->format('d.m.Y') }}</td>
            <td>{{ $r->returned_at?->format('d.m.Y') ?? '—' }}</td>
            <td><span class="status {{ $r->statusBadgeClass }}">{{ $r->statusLabel }}</span></td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center text-muted py-4">Нет записей</td></tr>
        @endforelse
        </tbody>
      </table>
      <div class="foot">Показано {{ $history->count() }} архивных заказа</div>
    </div>
  </div>
</div>
@endsection