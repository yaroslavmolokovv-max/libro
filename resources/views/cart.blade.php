@extends('layouts.app')
@section('content')
<div class="breadcrumb-libro"><a href="{{ route('home') }}">Главная</a> <span class="sep">/</span> <a href="{{ route('catalog') }}">Каталог</a> <span class="sep">/</span> Корзина</div>
<h1 class="page-title">Корзина бронирования</h1>
<p class="page-sub">Проверьте список перед оформлением брони.</p>

<div class="row g-4">
  <div class="col-md-8">
    <div class="cart-card">
      <div class="head">Книги для бронирования</div>
      @forelse($items as $it)
      <div class="cart-item">
        <div class="mini book-cover {{ $it->book->cover_path }}" style="width:46px;height:68px;font-size:.45rem;padding:.2rem"><div class="c-title" style="font-size:.5rem">{{ $it->book->title }}</div></div>
        <div class="flex-grow-1">
          <div class="nm">{{ $it->book->title }}</div>
          <div class="au">{{ $it->book->author }}</div>
        </div>
        <form method="POST" action="{{ route('cart.remove',$it) }}">@csrf @method('DELETE')
          <button class="icon-btn" type="submit"><i class="bi bi-trash"></i></button>
        </form>
      </div>
      @empty
      <div class="p-4 text-center text-muted">Корзина пуста</div>
      @endforelse
    </div>

    <div class="info-box mt-3">
      <div class="t"><i class="bi bi-info-circle"></i> Где забрать книги?</div>
      <div class="d">Дождитесь подтверждения. Информация о выдаче появится в разделе «Мои брони».</div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="summary-box">
      <h4>Итого: {{ $items->count() }} книги</h4>
      <p class="text-muted small">Бронирование бесплатно.</p>
      <hr>
      @if($items->count())
        <form method="POST" action="{{ route('cart.checkout') }}">@csrf
          <button class="btn btn-accent btn-block"><i class="bi bi-arrow-right"></i> Оформить бронь</button>
        </form>
      @endif
      <a href="{{ route('catalog') }}" class="btn btn-outline-libro btn-block mt-2"><i class="bi bi-arrow-left"></i> Продолжить поиск</a>
    </div>
  </div>
</div>
@endsection