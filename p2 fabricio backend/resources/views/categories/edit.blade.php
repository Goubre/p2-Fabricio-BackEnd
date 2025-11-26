@extends('layouts.app')
@section('content')
<h4>Editar</h4>
<form action="{{ route('categories.update',$category) }}" method="POST">@csrf @method('PUT')
<div class="mb-3"><label>Nome</label>
<input name="nome" class="form-control" value="{{ $category->nome }}" required></div>
<div class="mb-3"><label>Descrição</label>
<textarea name="descricao" class="form-control">{{ $category->descricao }}</textarea></div>
<button class="btn btn-primary">Atualizar</button>
<a href="{{ route('categories.index') }}" class="btn btn-link">Cancelar</a>
</form>@endsection
