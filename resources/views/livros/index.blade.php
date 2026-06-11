@extends('livros.layout')

@section('title', 'Acervo')

@section('content')

<div class="page-header">
    <h1>📚 Acervo de Livros</h1>
    <a href="{{ route('livros.create') }}" class="btn btn-primary">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Novo Livro
    </a>
</div>

{{-- Estatísticas --}}
<div class="stats-grid">
    <div class="stat-card total">
        <div class="stat-number">{{ $livros->total() }}</div>
        <div class="stat-label">Total de Livros</div>
    </div>
    <div class="stat-card disponivel">
        <div class="stat-number">{{ $totalDisponiveis }}</div>
        <div class="stat-label">Disponíveis</div>
    </div>
    <div class="stat-card emprestado">
        <div class="stat-number">{{ $totalEmprestados }}</div>
        <div class="stat-label">Emprestados</div>
    </div>
    <div class="stat-card reservado">
        <div class="stat-number">{{ $totalReservados }}</div>
        <div class="stat-label">Reservados</div>
    </div>
</div>

{{-- Card principal --}}
<div class="card">
    <div class="card-header">
        <h2>Lista de Livros</h2>

        {{-- Filtros --}}
        <form method="GET" action="{{ route('livros.index') }}" style="display:flex; gap:.5rem; flex-wrap:wrap;">
            <input
                type="text"
                name="busca"
                class="search-input"
                placeholder="Buscar título, autor ou gênero…"
                value="{{ request('busca') }}"
                style="max-width:260px;"
            >
            <select name="status" class="select-filter" onchange="this.form.submit()">
                <option value="">Todos os status</option>
                @foreach(['Disponível','Emprestado','Reservado'] as $opt)
                    <option value="{{ $opt }}" @selected(request('status') === $opt)>{{ $opt }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline">Filtrar</button>
            @if(request('busca') || request('status'))
                <a href="{{ route('livros.index') }}" class="btn btn-outline">Limpar</a>
            @endif
        </form>
    </div>

    @if($livros->isEmpty())
        <div class="empty-state">
            <svg width="52" height="52" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
            <h3>Nenhum livro encontrado</h3>
            <p>
                @if(request('busca') || request('status'))
                    Tente ajustar os filtros ou <a href="{{ route('livros.index') }}">ver todos</a>.
                @else
                    Comece cadastrando o primeiro livro da biblioteca!
                @endif
            </p>
        </div>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Ano</th>
                        <th>Gênero</th>
                        <th>Páginas</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($livros as $livro)
                    <tr>
                        <td class="td-title">
                            <a href="{{ route('livros.show', $livro) }}">{{ $livro->titulo }}</a>
                        </td>
                        <td>{{ $livro->autor }}</td>
                        <td class="td-muted">{{ $livro->ano_publicacao }}</td>
                        <td class="td-muted">{{ $livro->genero ?: '—' }}</td>
                        <td class="td-muted">{{ $livro->quantidade_paginas ? number_format($livro->quantidade_paginas) : '—' }}</td>
                        <td>
                            <span class="badge badge-{{ Str::lower(iconv('UTF-8','ASCII//TRANSLIT',$livro->status)) }}">
                                {{ $livro->status }}
                            </span>
                        </td>
                        <td>
                            <div class="actions-cell">
                                <a href="{{ route('livros.show', $livro) }}" class="btn btn-outline btn-sm" title="Ver detalhes">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                </a>
                                <a href="{{ route('livros.edit', $livro) }}" class="btn btn-warning btn-sm" title="Editar">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-danger btn-sm"
                                    title="Excluir"
                                    onclick="confirmarExclusao({{ $livro->id }})"
                                >
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                        <path d="M10 11v6M14 11v6"/>
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        @if($livros->hasPages())
        <div class="pagination-wrapper">
            <span class="pagination-info">
                Exibindo {{ $livros->firstItem() }}–{{ $livros->lastItem() }} de {{ $livros->total() }} livros
            </span>
            {{ $livros->links('livros.pagination') }}
        </div>
        @endif
    @endif
</div>

@endsection
