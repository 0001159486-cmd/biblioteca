<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LivroController extends Controller
{
    /**
     * Lista todos os livros com filtro opcional por status.
     */
    public function index(Request $request): View
    {
        $query = Livro::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('busca')) {
            $busca = $request->busca;
            $query->where(function ($q) use ($busca) {
                $q->where('titulo', 'like', "%{$busca}%")
                  ->orWhere('autor', 'like', "%{$busca}%")
                  ->orWhere('genero', 'like', "%{$busca}%");
            });
        }

        $livros = $query->orderBy('titulo')->paginate(10)->withQueryString();

        $totalDisponiveis = Livro::where('status', 'Disponível')->count();
        $totalEmprestados = Livro::where('status', 'Emprestado')->count();
        $totalReservados  = Livro::where('status', 'Reservado')->count();

        return view('livros.index', compact(
            'livros',
            'totalDisponiveis',
            'totalEmprestados',
            'totalReservados'
        ));
    }

    /**
     * Exibe formulário de cadastro.
     */
    public function create(): View
    {
        $statusOpcoes = Livro::$statusOpcoes;
        return view('livros.create', compact('statusOpcoes'));
    }

    /**
     * Salva novo livro.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo'             => 'required|string|max:255',
            'autor'              => 'required|string|max:255',
            'ano_publicacao'     => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'genero'             => 'nullable|string|max:100',
            'quantidade_paginas' => 'nullable|integer|min:1',
            'status'             => 'required|in:Disponível,Emprestado,Reservado',
        ], [
            'titulo.required'             => 'O título é obrigatório.',
            'autor.required'              => 'O autor é obrigatório.',
            'ano_publicacao.required'     => 'O ano de publicação é obrigatório.',
            'ano_publicacao.integer'      => 'O ano deve ser um número inteiro.',
            'ano_publicacao.min'          => 'O ano deve ser válido.',
            'ano_publicacao.max'          => 'O ano não pode ser futuro.',
            'quantidade_paginas.integer'  => 'A quantidade de páginas deve ser um número.',
            'quantidade_paginas.min'      => 'A quantidade de páginas deve ser pelo menos 1.',
            'status.required'             => 'O status é obrigatório.',
            'status.in'                   => 'Status inválido.',
        ]);

        Livro::create($validated);

        return redirect()->route('livros.index')
            ->with('sucesso', 'Livro cadastrado com sucesso!');
    }

    /**
     * Exibe detalhes de um livro.
     */
    public function show(Livro $livro): View
    {
        return view('livros.show', compact('livro'));
    }

    /**
     * Exibe formulário de edição.
     */
    public function edit(Livro $livro): View
    {
        $statusOpcoes = Livro::$statusOpcoes;
        return view('livros.edit', compact('livro', 'statusOpcoes'));
    }

    /**
     * Atualiza os dados do livro.
     */
    public function update(Request $request, Livro $livro): RedirectResponse
    {
        $validated = $request->validate([
            'titulo'             => 'required|string|max:255',
            'autor'              => 'required|string|max:255',
            'ano_publicacao'     => 'required|integer|min:1000|max:' . (date('Y') + 1),
            'genero'             => 'nullable|string|max:100',
            'quantidade_paginas' => 'nullable|integer|min:1',
            'status'             => 'required|in:Disponível,Emprestado,Reservado',
        ], [
            'titulo.required'             => 'O título é obrigatório.',
            'autor.required'              => 'O autor é obrigatório.',
            'ano_publicacao.required'     => 'O ano de publicação é obrigatório.',
            'ano_publicacao.integer'      => 'O ano deve ser um número inteiro.',
            'ano_publicacao.min'          => 'O ano deve ser válido.',
            'ano_publicacao.max'          => 'O ano não pode ser futuro.',
            'quantidade_paginas.integer'  => 'A quantidade de páginas deve ser um número.',
            'quantidade_paginas.min'      => 'A quantidade de páginas deve ser pelo menos 1.',
            'status.required'             => 'O status é obrigatório.',
            'status.in'                   => 'Status inválido.',
        ]);

        $livro->update($validated);

        return redirect()->route('livros.show', $livro)
            ->with('sucesso', 'Livro atualizado com sucesso!');
    }

    /**
     * Exclui o livro.
     */
    public function destroy(Livro $livro): RedirectResponse
    {
        $livro->delete();

        return redirect()->route('livros.index')
            ->with('sucesso', 'Livro excluído com sucesso!');
    }
}
