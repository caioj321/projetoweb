<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Livro extends Model
{
    use HasFactory, Notifiable;

    protected $table = "livros";

    protected $fillable = [
            'titulo',
            'autor',
            'nPaginas',
    ]; //

        protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }
}
