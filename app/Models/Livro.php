<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Livro extends Model
{
    use HasFactory;

    protected $table = 'livros';

    protected $fillable = [
        'titulo',
        'autor',
        'ano_publicacao',
        'genero',
        'quantidade_paginas',
        'status',
    ];

    public static array $statusOpcoes = [
        'Disponível',
        'Emprestado',
        'Reservado',
    ];

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Disponível' => 'badge-disponivel',
            'Emprestado' => 'badge-emprestado',
            'Reservado'  => 'badge-reservado',
            default      => 'badge-secondary',
        };
    }
}
