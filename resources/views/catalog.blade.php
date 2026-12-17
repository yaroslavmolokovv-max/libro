@extends('layouts.app')
@section('content')
<div class="breadcrumb-libro"><a href="{{ route('home') }}">Главная</a> <span class="sep">/</span> Каталог</div>
<h1 class="page-title">Каталог книг</h1>
<p class="page-sub">Найдите книгу по жанру, автору или названию.</p>

<div class="row g-4">
  <div class="col-md-3">
    <div class="filters">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Фильтры</h5>
        <a href="{{ route('catalog') }}" class="small text-muted">Сбросить</a>
      </div>
      <form method="GET" action="{{ route('catalog') }}">
        <div class="grp">
          <b class="d-block mb-2">Жанр</b>
          @foreach($allGenres as $g)
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="genres[]" value="{{ $g }}" id="g{{ $loop->index }}" {{ in_array($g,$genres??[])?'checked':'' }}>
            <label class="form-check-label" for="g{{ $loop->index }}">{{ $g }}</label>
          </div>
          @endforeach
        </div>
        <div class="grp">
          <b class="d-block mb-2">Год</b>
          <input type="range" class="form-range" name="year" min="1800" max="2025" value="{{ $yearMax }}">
          <div class="d-flex justify-content-between small text-muted"><span>1800</span><span>2025</span></div>
        </div>
        <div class="grp">
          <b class="d-block mb-2">Наличие</b>
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="available" value="1" id="av" {{ $onlyAvailable?'checked':'' }}>
            <label class="form-check-label" for="av">Только в наличии</label>
          </div>
        </div>
        <button class="btn btn-accent btn-block mt-3">Применить</button>
      </form>
    </div>
  </div>

  <div class="col-md-9">
    <div class="d-flex gap-2 mb-3">
      <form action="{{ route('catalog') }}" method="GET" class="input-group flex-grow-1">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" name="q" class="form-control" placeholder="Поиск по названию, автору, ISBN" value="{{ $q }}">
      </form>
      <select class="form-select" style="max-width:200px" onchange="location=this.value">
        <option value="{{ route('catalog',['q'=>$q]) }}">По популярности</option>
      </select>
    </div>
    <p class="text-muted small mb-3">Найдено {{ $books->total() }} книги</p>

    <div class="row g-3">
      @foreach($books as $b)
      <div class="col-md-4">
        <a href="{{ route('book.show',$b) }}" class="book-card">
          <div class="cover-wrap"><div class="book-cover {{ $b->cover_path }}"><div class="c-author">{{ $b->author }}</div><div class="c-title">{{ $b->title }}</div><div class="c-foot">ИЗДАНИЕ · LIBRO</div></div></div>
          <div class="body">
            <div class="title">{{ $b->title }}</div>
            <div class="author">{{ $b->author }} · {{ $b->year }}</div>
            @if($b->available_copies>0)<span class="badge-avail">В наличии</span>
            @else<span class="badge-res">Нет в наличии</span>@endif
          </div>
        </a>
      </div>
      @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">{{ $books->links() }}</div>
  </div>
</div>
@endsection