@extends('livros.layout')

@section('title', $livro->titulo)

@section('content')

<div class="breadcrumb">
    <a href="{{ route('livros.index') }}">Acervo</a>
    <span>/</span>
    <span>{{ Str::limit($livro->titulo, 40) }}</span>
</div>

<div class="page-header">
    <h1>Detalhes do Livro</h1>
    <div style="display:flex; gap:.5rem;">
        <a href="{{ route('livros.edit', $livro) }}" class="btn btn-warning">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
            Editar
        </a>
        <button type="button" class="btn btn-danger" onclick="confirmarExclusao({{ $livro->id }})">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                <path d="M10 11v6M14 11v6"/>
                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
            </svg>
            Excluir
        </button>
    </div>
</div>

<div class="card">
    <div class="card-body">

        {{-- Header do livro --}}
        <div class="detail-header">
            <div class="book-icon">📖</div>
            <div>
                <div class="detail-title">{{ $livro->titulo }}</div>
                <div class="detail-author">{{ $livro->autor }}</div>
                <div style="margin-top:.75rem;">
                    <span class="badge badge-{{ Str::lower(iconv('UTF-8','ASCII//TRANSLIT',$livro->status)) }}">
                        {{ $livro->status }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Detalhes --}}
        <div class="detail-grid">

            <div class="detail-item">
                <div class="detail-label">Título</div>
                <div class="detail-value">{{ $livro->titulo }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Autor</div>
                <div class="detail-value">{{ $livro->autor }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Ano de Publicação</div>
                <div class="detail-value">{{ $livro->ano_publicacao }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Gênero</div>
                <div class="detail-value">{{ $livro->genero ?: '—' }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Quantidade de Páginas</div>
                <div class="detail-value">
                    {{ $livro->quantidade_paginas ? number_format($livro->quantidade_paginas) . ' páginas' : '—' }}
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value">
                    <span class="badge badge-{{ Str::lower(iconv('UTF-8','ASCII//TRANSLIT',$livro->status)) }}">
                        {{ $livro->status }}
                    </span>
                </div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Cadastrado em</div>
                <div class="detail-value">{{ $livro->created_at->format('d/m/Y \à\s H:i') }}</div>
            </div>

            <div class="detail-item">
                <div class="detail-label">Última atualização</div>
                <div class="detail-value">{{ $livro->updated_at->format('d/m/Y \à\s H:i') }}</div>
            </div>

        </div>

    </div>
</div>

<div style="margin-top:1rem;">
    <a href="{{ route('livros.index') }}" class="btn btn-outline">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Voltar ao Acervo
    </a>
</div>

@endsection
