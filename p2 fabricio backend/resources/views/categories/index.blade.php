@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4>Lista</h4>
<a href="{{ route('categories.create') }}" class="btn btn-primary">Nova</a></div>
<table class="table table-striped"><thead><tr>
<th>ID</th><th>Nome</th><th>Desc</th><th>Ações</th></tr></thead>
<tbody>@foreach($categories as $c)
<tr><td>{{ $c->id }}</td><td>{{ $c->nome }}</td><td>{{ $c->descricao }}</td>
<td><a href="{{ route('categories.edit',$c) }}" class="btn btn-sm btn-secondary">Editar</a>
<form action="{{ route('categories.destroy',$c) }}" method="POST" style="display:inline-block">
@csrf @method('DELETE')
<button class="btn btn-sm btn-danger">Excluir</button></form></td></tr>
@endforeach</tbody></table>{{ $categories->links() }}
@endsection
