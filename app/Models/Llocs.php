<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Llocs extends Model
{
    protected $table = 'llocs';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'id_user',
        'name',
        'categoria',
        'ciutat',
        'descripcio',
        'valoracio',
        'created_at',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}