@extends('layouts.app')
@section('content')
<h4>Criar</h4>
<form action="{{ route('categories.store') }}" method="POST">@csrf
<div class="mb-3"><label>Nome</label>
<input name="nome" class="form-control" required></div>
<div class="mb-3"><label>Descrição</label>
<textarea name="descricao" class="form-control"></textarea></div>
<button class="btn btn-primary">Salvar</button>
<a href="{{ route('categories.index') }}" class="btn btn-link">Cancelar</a>
</form>@endsection
