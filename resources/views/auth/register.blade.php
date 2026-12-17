@extends('layouts.guest')
@section('content')
<div class="auth-card">
  <div class="logo"><i class="bi bi-book"></i></div>
  <h2>Регистрация</h2>
  <p class="sub">Создайте аккаунт, чтобы бронировать книги.</p>

  <div class="auth-tabs">
    <a href="{{ route('login') }}">Вход</a>
    <a href="{{ route('register') }}" class="active">Регистрация</a>
  </div>

  <form method="POST" action="{{ route('register') }}">@csrf
    <div class="mb-3">
      <label class="form-label">ФИО</label>
      <input type="text" name="name" class="form-control" placeholder="Введите фамилию, имя и отчество" value="{{ old('name') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Логин</label>
      <input type="text" name="login" class="form-control" placeholder="Придумайте логин" value="{{ old('login') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" placeholder="name@example.com" value="{{ old('email') }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Пароль</label>
      <div class="input-group">
        <input type="password" name="password" class="form-control" placeholder="Придумайте пароль" required>
        <span class="input-group-text"><i class="bi bi-eye"></i></span>
      </div>
    </div>
    <button class="btn btn-accent btn-block">Зарегистрироваться</button>
  </form>
  <div class="text-center mt-3"><a href="{{ route('login') }}" class="small">Уже есть аккаунт? Войти</a></div>
</div>
@endsection