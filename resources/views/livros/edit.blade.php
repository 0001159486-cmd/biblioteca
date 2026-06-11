@extends('livros.layout')

@section('title', 'Editar: ' . $livro->titulo)

@section('content')

<div class="breadcrumb">
    <a href="{{ route('livros.index') }}">Acervo</a>
    <span>/</span>
    <a href="{{ route('livros.show', $livro) }}">{{ Str::limit($livro->titulo, 40) }}</a>
    <span>/</span>
    <span>Editar</span>
</div>

<div class="page-header">
    <h1>✏️ Editar Livro</h1>
</div>

<div class="card">
    <div class="card-header">
        <h2>{{ $livro->titulo }}</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('livros.update', $livro) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- Título --}}
                <div class="form-group full">
                    <label for="titulo">Título <span class="required">*</span></label>
                    <input
                        type="text"
                        id="titulo"
                        name="titulo"
                        class="form-control @error('titulo') is-invalid @enderror"
                        value="{{ old('titulo', $livro->titulo) }}"
                        placeholder="Ex: Dom Quixote"
                        autofocus
                    >
                    @error('titulo')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Autor --}}
                <div class="form-group">
                    <label for="autor">Autor <span class="required">*</span></label>
                    <input
                        type="text"
                        id="autor"
                        name="autor"
                        class="form-control @error('autor') is-invalid @enderror"
                        value="{{ old('autor', $livro->autor) }}"
                        placeholder="Ex: Miguel de Cervantes"
                    >
                    @error('autor')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Ano de Publicação --}}
                <div class="form-group">
                    <label for="ano_publicacao">Ano de Publicação <span class="required">*</span></label>
                    <input
                        type="number"
                        id="ano_publicacao"
                        name="ano_publicacao"
                        class="form-control @error('ano_publicacao') is-invalid @enderror"
                        value="{{ old('ano_publicacao', $livro->ano_publicacao) }}"
                        placeholder="Ex: 1605"
                        min="1000"
                        max="{{ date('Y') + 1 }}"
                    >
                    @error('ano_publicacao')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Gênero --}}
                <div class="form-group">
                    <label for="genero">Gênero</label>
                    <input
                        type="text"
                        id="genero"
                        name="genero"
                        class="form-control @error('genero') is-invalid @enderror"
                        value="{{ old('genero', $livro->genero) }}"
                        placeholder="Ex: Romance, Ficção Científica…"
                    >
                    @error('genero')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Quantidade de Páginas --}}
                <div class="form-group">
                    <label for="quantidade_paginas">Quantidade de Páginas</label>
                    <input
                        type="number"
                        id="quantidade_paginas"
                        name="quantidade_paginas"
                        class="form-control @error('quantidade_paginas') is-invalid @enderror"
                        value="{{ old('quantidade_paginas', $livro->quantidade_paginas) }}"
                        placeholder="Ex: 350"
                        min="1"
                    >
                    @error('quantidade_paginas')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label for="status">Status <span class="required">*</span></label>
                    <select
                        id="status"
                        name="status"
                        class="form-control @error('status') is-invalid @enderror"
                    >
                        <option value="">Selecione…</option>
                        @foreach($statusOpcoes as $opt)
                            <option value="{{ $opt }}" @selected(old('status', $livro->status) === $opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

            </div>{{-- /form-grid --}}

            <div class="form-actions">
                <a href="{{ route('livros.show', $livro) }}" class="btn btn-outline">Cancelar</a>
                <button type="submit" class="btn btn-primary">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                        <polyline points="17 21 17 13 7 13 7 21"/>
                        <polyline points="7 3 7 8 15 8"/>
                    </svg>
                    Salvar Alterações
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
