@extends('layouts.admin')
@section('crumb','Управление / Дашборд')
@section('content')
<h1 class="serif" style="font-size:2.4rem">Дашборд</h1>
<p class="text-muted mb-4">Сводка по фонду, читателям и выдаче книг.</p>

<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="stat-card"><div class="d-flex justify-content-between"><div><div class="lbl">Всего книг</div><div class="num">{{ number_format($totalBooks,0,'.',' ') }}</div><div class="sub">Названий в каталоге</div></div><div class="ic"><i class="bi bi-book"></i></div></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="d-flex justify-content-between"><div><div class="lbl">Читатели</div><div class="num">{{ $totalReaders }}</div><div class="sub">Зарегистрированы</div></div><div class="ic"><i class="bi bi-people"></i></div></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="d-flex justify-content-between"><div><div class="lbl">Новые заявки</div><div class="num">{{ $newRequests }}</div><div class="sub">Ожидают обработки</div></div><div class="ic"><i class="bi bi-clipboard-data"></i></div></div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="d-flex justify-content-between"><div><div class="lbl">Выдано</div><div class="num">{{ $issued }}</div><div class="sub">Экземпляра на руках</div></div><div class="ic green"><i class="bi bi-box-seam"></i></div></div></div></div>
</div>

<div class="tbl">
  <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
    <div><b class="serif" style="font-size:1.3rem">Последние заявки</b><div class="small text-muted">Новые бронирования и недавние выдачи</div></div>
    <a href="{{ route('admin.reservations') }}" class="text-muted small">Все заявки <i class="bi bi-arrow-right"></i></a>
  </div>
  <table class="table mb-0">
    <thead><tr><th>№ заявки</th><th>Читатель</th><th>Книга</th><th>Дата</th><th>Статус</th><th>Действия</th></tr></thead>
    <tbody>
    @foreach($latest as $r)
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
  <div class="foot">Показано {{ $latest->count() }} последних заявок</div>
</div>
@endsection