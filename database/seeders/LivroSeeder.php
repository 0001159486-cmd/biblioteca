<?php

namespace Database\Seeders;

use App\Models\Livro;
use Illuminate\Database\Seeder;

class LivroSeeder extends Seeder
{
    public function run(): void
    {
        $livros = [
            ['titulo' => 'Dom Casmurro',           'autor' => 'Machado de Assis',    'ano_publicacao' => 1899, 'genero' => 'Romance',            'quantidade_paginas' => 256, 'status' => 'Disponível'],
            ['titulo' => 'O Cortiço',               'autor' => 'Aluísio Azevedo',     'ano_publicacao' => 1890, 'genero' => 'Naturalismo',         'quantidade_paginas' => 288, 'status' => 'Emprestado'],
            ['titulo' => 'Grande Sertão: Veredas',  'autor' => 'João Guimarães Rosa', 'ano_publicacao' => 1956, 'genero' => 'Literatura Brasileira','quantidade_paginas' => 608, 'status' => 'Disponível'],
            ['titulo' => 'A Hora da Estrela',       'autor' => 'Clarice Lispector',   'ano_publicacao' => 1977, 'genero' => 'Romance',            'quantidade_paginas' => 88,  'status' => 'Reservado'],
            ['titulo' => 'Memórias Póstumas',       'autor' => 'Machado de Assis',    'ano_publicacao' => 1881, 'genero' => 'Romance',            'quantidade_paginas' => 200, 'status' => 'Disponível'],
            ['titulo' => '1984',                    'autor' => 'George Orwell',       'ano_publicacao' => 1949, 'genero' => 'Distopia',           'quantidade_paginas' => 328, 'status' => 'Emprestado'],
            ['titulo' => 'O Senhor dos Anéis',      'autor' => 'J.R.R. Tolkien',      'ano_publicacao' => 1954, 'genero' => 'Fantasia',           'quantidade_paginas' => 1178,'status' => 'Disponível'],
            ['titulo' => 'Cem Anos de Solidão',     'autor' => 'Gabriel García Márquez','ano_publicacao' => 1967,'genero' => 'Realismo Mágico',   'quantidade_paginas' => 432, 'status' => 'Disponível'],
        ];

        foreach ($livros as $livro) {
            Livro::create($livro);
        }
    }
}
