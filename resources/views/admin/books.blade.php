@extends('layouts.admin')
@section('crumb','Управление / Книги')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div><h1 class="serif mb-1">Управление фондом</h1><div class="text-muted">Добавляйте книги и следите за количеством экземпляров.</div></div>
  <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#addBookModal"><i class="bi bi-plus"></i> Добавить книгу</button>
</div>

<div class="d-flex gap-2 mb-3">
  <form action="{{ route('admin.books') }}" method="GET" class="input-group" style="max-width:400px">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
    <input name="q" class="form-control" placeholder="Поиск по названию, автору, ISBN" value="{{ $q }}">
  </form>
  <select class="form-select" style="max-width:180px" onchange="location='{{ route('admin.books') }}?genre='+this.value">
    <option value="">Все жанры</option>
    @foreach($allGenres as $g)<option value="{{ $g }}" {{ $genre==$g?'selected':'' }}>{{ $g }}</option>@endforeach
  </select>
  <div class="ms-auto text-muted small align-self-center">{{ number_format($books->total(),0,'.',' ') }} книг в фонде</div>
</div>

<div class="tbl">
  <table class="table mb-0">
    <thead><tr><th>Обложка</th><th>Название</th><th>Автор</th><th>Жанр</th><th>Экземпляров</th><th>Действия</th></tr></thead>
    <tbody>
    @foreach($books as $b)
      <tr>
        <td><div class="book-cover {{ $b->cover_path }}" style="width:40px;height:60px;font-size:.35rem;padding:.15rem"><div class="c-title" style="font-size:.45rem">{{ $b->title }}</div></div></td>
        <td><b>{{ $b->title }}</b></td>
        <td>{{ $b->author }}</td>
        <td>{{ $b->genre }}</td>
        <td><b>{{ $b->available_copies }}</b> / {{ $b->total_copies }}</td>
        <td>
          <button class="btn btn-sm btn-outline-libro"><i class="bi bi-pencil"></i></button>
          <form method="POST" action="{{ route('admin.books.destroy',$b) }}" class="d-inline">@csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="foot d-flex justify-content-between">
    <span>Показано {{ $books->firstItem() }}–{{ $books->lastItem() }} из {{ $books->total() }} книг</span>
    {{ $books->links() }}
  </div>
</div>

<!-- Модалка добавления книги (скрин 12) -->
<div class="modal fade" id="addBookModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="POST" action="{{ route('admin.books.store') }}">@csrf
      <div class="modal-header"><h5 class="modal-title serif">Добавление книги</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label class="form-label">Название</label><input name="title" class="form-control" placeholder="Введите название книги" required></div>
        <div class="mb-3"><label class="form-label">Автор</label><input name="author" class="form-control" placeholder="Укажите автора книги" required></div>
        <div class="row mb-3">
          <div class="col"><label class="form-label">ISBN</label><input name="isbn" class="form-control" placeholder="Введите ISBN"></div>
          <div class="col"><label class="form-label">Год</label><input name="year" type="number" class="form-control" placeholder="ГГГГ"></div>
        </div>
        <div class="mb-3"><label class="form-label">Жанр</label>
          <select name="genre" class="form-select" required><option value="">Выберите жанр</option>
            @foreach(['Роман','Фантастика','Повесть','Детектив','Научпоп'] as $g)<option value="{{ $g }}">{{ $g }}</option>@endforeach
          </select>
        </div>
        <div class="mb-3"><label class="form-label">Описание</label><textarea name="description" class="form-control" rows="3" placeholder="Добавьте краткое описание книги"></textarea></div>
        <div class="row">
          <div class="col"><label class="form-label">Всего экземпляров</label><input name="total_copies" type="number" class="form-control" value="0" min="0" required></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-libro" data-bs-dismiss="modal">Отмена</button>
        <button class="btn btn-accent">Добавить книгу</button>
      </div>
      </form>
    </div>
  </div>
</div>
@endsection