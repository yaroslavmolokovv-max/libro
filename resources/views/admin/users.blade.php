@extends('layouts.admin')
@section('crumb','Управление / Читатели')
@section('content')
<h1 class="serif" style="font-size:2.4rem">Читатели</h1>
<p class="text-muted mb-3">Просматривайте данные пользователей и управляйте их учётными записями.</p>

<div class="d-flex gap-2 mb-3">
  <form action="{{ route('admin.users') }}" method="GET" class="input-group" style="max-width:380px">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
    <input name="q" class="form-control" placeholder="Поиск по ФИО или email" value="{{ $q }}">
  </form>
  <select class="form-select" style="max-width:180px" onchange="location='{{ route('admin.users') }}?role='+this.value">
    <option value="">Все роли</option>
    @foreach(['reader'=>'Читатель','librarian'=>'Библиотекарь','admin'=>'Администратор'] as $k=>$v)
      <option value="{{ $k }}" {{ $role==$k?'selected':'' }}>{{ $v }}</option>
    @endforeach
  </select>
</div>

<div class="tbl">
  <table class="table mb-0">
    <thead><tr><th>ФИО</th><th>Email</th><th>Роль</th><th>Действия</th></tr></thead>
    <tbody>
    @foreach($users as $u)
      <tr>
        <td><b>{{ $u->name }}</b></td>
        <td>{{ $u->email }}</td>
        <td>
          <form method="POST" action="{{ route('admin.users.role',$u) }}" class="d-inline-flex gap-1 align-items-center">@csrf @method('PATCH')
            <select name="role" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
              <option value="reader" {{ $u->role=='reader'?'selected':'' }}>Читатель</option>
              <option value="librarian" {{ $u->role=='librarian'?'selected':'' }}>Библиотекарь</option>
              <option value="admin" {{ $u->role=='admin'?'selected':'' }}>Администратор</option>
            </select>
          </form>
        </td>
        <td>
          <button class="btn btn-sm btn-outline-libro"><i class="bi bi-pencil"></i></button>
          @if($u->id !== auth()->id())
          <form method="POST" action="{{ route('admin.users.destroy',$u) }}" class="d-inline">@csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
          </form>
          @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="foot">Показано {{ $users->count() }} записей</div>
</div>
@endsection