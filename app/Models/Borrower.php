<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrower extends Model
{
    protected $fillable = ['name', 'phone'];
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
