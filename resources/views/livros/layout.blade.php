<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Biblioteca') – Sistema de Livros</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="{{ route('livros.index') }}" class="navbar-brand">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
        Biblioteca
    </a>
    <div class="navbar-links">
        <a href="{{ route('livros.index') }}">Acervo</a>
        <a href="{{ route('livros.create') }}">+ Novo Livro</a>
    </div>
</nav>

<div class="container">

    @if(session('sucesso'))
        <div class="alert alert-success">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            {{ session('sucesso') }}
        </div>
    @endif

    @yield('content')
</div>

<script>
function confirmarExclusao(id) {
    document.getElementById('modal-excluir').classList.add('active');
    document.getElementById('form-excluir').action = '/livros/' + id;
}
function fecharModal() {
    document.getElementById('modal-excluir').classList.remove('active');
}
</script>

<!-- Modal de confirmação de exclusão -->
<div class="modal-overlay" id="modal-excluir">
    <div class="modal-box">
        <h3>Excluir Livro</h3>
        <p>Tem certeza que deseja excluir este livro? Esta ação não pode ser desfeita.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" onclick="fecharModal()">Cancelar</button>
            <form id="form-excluir" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Excluir</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
