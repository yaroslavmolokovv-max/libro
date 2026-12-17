@extends('layouts.app')
@section('content')
<div class="breadcrumb-libro"><a href="{{ route('home') }}">Главная</a> <span class="sep">/</span> Личный кабинет</div>
<h1 class="page-title">Профиль</h1>
<div class="row g-4">
  <div class="col-md-3">
    <div class="card"><div class="card-body p-2">
      <div class="small text-muted px-3 pt-2">АККАУНТ</div>
      <a href="{{ route('account.reservations') }}" class="d-block px-3 py-2 rounded"><i class="bi bi-book"></i> Мои брони</a>
      <a href="{{ route('account.history') }}" class="d-block px-3 py-2 rounded"><i class="bi bi-clock-history"></i> История</a>
      <a href="{{ route('account.profile') }}" class="d-block px-3 py-2 rounded" style="background:var(--accent);color:#fff"><i class="bi bi-person"></i> Профиль</a>
    </div></div>
  </div>
  <div class="col-md-6">
    <form method="POST" action="{{ route('account.profile.update') }}">@csrf @method('PATCH')
      <div class="mb-3"><label class="form-label">ФИО</label><input name="name" class="form-control" value="{{ auth()->user()->name }}"></div>
      <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="{{ auth()->user()->email }}"></div>
      <button class="btn btn-accent">Сохранить</button>
    </form>
  </div>
</div>
@endsection