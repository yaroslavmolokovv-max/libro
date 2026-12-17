@extends('layouts.guest')
@section('content')
<div class="auth-card">
  <div class="logo"><i class="bi bi-book"></i></div>
  <h2>Добро пожаловать</h2>
  <p class="sub">Войдите, чтобы бронировать книги.</p>

  <div class="auth-tabs">
    <a href="{{ route('login') }}" class="active">Вход</a>
    <a href="{{ route('register') }}">Регистрация</a>
  </div>

  <form method="POST" action="{{ route('login') }}">@csrf
    <div class="mb-3">
      <label class="form-label">Электронная почта</label>
      <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="name@example.ru" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Пароль</label>
      <div class="input-group">
        <input type="password" name="password" class="form-control" placeholder="Введите пароль" required>
        <span class="input-group-text"><i class="bi bi-eye"></i></span>
      </div>
    </div>
    <button class="btn btn-accent btn-block">Войти</button>
  </form>
  <div class="text-center mt-3"><a href="#" class="small text-muted">Забыли пароль?</a></div>
</div>
@endsection