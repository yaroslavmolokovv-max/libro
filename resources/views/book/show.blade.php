@extends('layouts.app')
@section('content')
<div class="breadcrumb-libro">
  <a href="{{ route('home') }}">Главная</a> <span class="sep">/</span>
  <a href="{{ route('catalog') }}">Каталог</a> <span class="sep">/</span>
  {{ $book->title }}
</div>

<div class="row g-4">
  <div class="col-md-5">
    <div class="detail-cover">
      <div class="book-cover {{ $book->cover_path }}">
        <div class="c-author">{{ $book->author }}</div>
        <div class="c-title">{{ $book->title }}</div>
        <div class="c-foot">ИЗДАНИЕ · LIBRO</div>
      </div>
    </div>
  </div>
  <div class="col-md-7">
    <span class="tag-roman">● {{ $book->genre ?? 'Роман' }}</span>
    <h1 class="serif" style="font-size:2.6rem;margin-bottom:.3rem">{{ $book->title }}</h1>
    <div class="text-muted mb-3">{{ $book->author }}</div>

    <div class="meta-row">
      <div><div class="lbl">Год первой публикации</div><div class="val">{{ $book->year }}</div></div>
      <div><div class="lbl">ISBN</div><div class="val">{{ $book->isbn }}</div></div>
    </div>

    <h4 class="serif mt-4 mb-2">О книге</h4>
    <p class="text-muted">{{ $book->description }}</p>

    <div class="d-flex align-items-center gap-2 mb-3">
      <span class="avail-dot"></span>
      <b>Доступно {{ $book->available_copies }} из {{ $book->total_copies }}</b>
    </div>

    <div class="d-flex gap-2">
      @auth
        <form method="POST" action="{{ route('cart.add',$book) }}">@csrf
          <button class="btn btn-accent">Забронировать</button>
        </form>
        <a href="#" class="btn btn-outline-libro"><i class="bi bi-heart"></i> В избранное</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-accent">Войти, чтобы забронировать</a>
      @endauth
    </div>

    <div class="info-box mt-4">
      <div class="t"><i class="bi bi-info-circle"></i> Как получить книгу</div>
      <div class="d">После подтверждения брони заберите книгу в библиотеке.</div>
    </div>
  </div>
</div>
@endsection