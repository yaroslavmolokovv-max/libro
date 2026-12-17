@extends('layouts.app')
@section('content')
<div class="hero">
  <div class="row align-items-center">
    <div class="col-md-7">
      <span class="hero-badge">● ОНЛАЙН-БИБЛИОТЕКА</span>
      <h1>Найдите и забронируйте книгу онлайн</h1>
      <p>Выберите книгу в каталоге и заберите её в библиотеке.</p>
      <a href="{{ route('catalog') }}" class="btn btn-accent">Перейти в каталог <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="col-md-5 text-center">
      <div class="d-flex justify-content-center gap-2">
        <div class="book-cover cover-dune" style="transform:rotate(-8deg)"><div class="c-author">ФРЭНК ГЕРБЕРТ</div><div class="c-title">ДЮНА</div><div class="c-foot">ИЗДАНИЕ · LIBRO</div></div>
        <div class="book-cover cover-margarita" style="transform:scale(1.1)"><div class="c-author">МИХАИЛ БУЛГАКОВ</div><div class="c-title">МАСТЕР И МАРГАРИТА</div><div class="c-foot">ИЗДАНИЕ · LIBRO</div></div>
        <div class="book-cover cover-prince" style="transform:rotate(8deg)"><div class="c-author">АНТУАН ДЕ СЕНТ-ЭКЗЮПЕРИ</div><div class="c-title">МАЛЕНЬКИЙ ПРИНЦ</div><div class="c-foot">ИЗДАНИЕ · LIBRO</div></div>
      </div>
    </div>
  </div>
</div>

<div class="section-head">
  <div><h2>Популярные книги</h2><div class="sub">Четыре книги, с которых стоит начать</div></div>
  <a href="{{ route('catalog') }}" class="text-muted">Весь каталог <i class="bi bi-arrow-right"></i></a>
</div>

<div class="row g-4">
  @foreach($popular as $b)
  <div class="col-md-3">
    <a href="{{ route('book.show',$b) }}" class="book-card">
      <div class="cover-wrap"><div class="book-cover {{ $b->cover_path }}"><div class="c-author">{{ $b->author }}</div><div class="c-title">{{ $b->title }}</div><div class="c-foot">ИЗДАНИЕ · LIBRO</div></div></div>
      <div class="body">
        <div class="title">{{ $b->title }}</div>
        <div class="author">{{ $b->author }}</div>
        @if($b->available_copies>0)<span class="badge-avail">В наличии</span>
        @else<span class="badge-res">Нет в наличии</span>@endif
      </div>
    </a>
  </div>
  @endforeach
</div>
@endsection