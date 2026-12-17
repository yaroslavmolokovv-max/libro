@extends('layouts.admin')
@section('crumb','Управление / Заявки')
@section('content')
<h1 class="serif" style="font-size:2.4rem">Заявки</h1>
<p class="text-muted mb-3">Обрабатывайте заявки читателей и отслеживайте выдачу книг.</p>

<div class="d-flex gap-2 mb-3">
  <form action="{{ route('admin.reservations') }}" method="GET" class="input-group" style="max-width:380px">
    <span class="input-group-text"><i class="bi bi-search"></i></span>
    <input name="q" class="form-control" placeholder="Поиск по номеру, читателю или книге" value="{{ $q }}">
  </form>
  <select class="form-select" style="max-width:180px" onchange="location='{{ route('admin.reservations') }}?status='+this.value">
    <option value="">Все статусы</option>
    @foreach(['new'=>'Новая','processing'=>'В обработке','issued'=>'Выдана','returned'=>'Возвращена','cancelled'=>'Отменена'] as $k=>$v)
      <option value="{{ $k }}" {{ $status==$k?'selected':'' }}>{{ $v }}</option>
    @endforeach
  </select>
</div>

<div class="tbl">
  <table class="table mb-0">
    <thead><tr><th>№</th><th>Читатель</th><th>Книга</th><th>Дата</th><th>Статус</th><th>Действия</th></tr></thead>
    <tbody>
    @foreach($reservations as $r)
      <tr>
        <td><b>{{ $r->order_number }}</b></td>
        <td>{{ $r->user->name }}</td>
        <td>{{ $r->book->title }}</td>
        <td>{{ $r->reserved_at?->format('d.m.Y') }}</td>
        <td><span class="status {{ $r->statusBadgeClass }}">{{ $r->statusLabel }}</span></td>
        <td>
          @if(in_array($r->status,['new','processing']))
            <form method="POST" action="{{ route('admin.reservations.issue',$r) }}" class="d-inline">@csrf<button class="btn btn-sm btn-accent">Выдать</button></form>
            <form method="POST" action="{{ route('admin.reservations.reject',$r) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger">Отклонить</button></form>
          @else — @endif
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <div class="foot">Показано {{ $reservations->count() }} последних заявок</div>
</div>
@endsection