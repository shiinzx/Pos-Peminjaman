<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'stock'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);

        
    }
}
