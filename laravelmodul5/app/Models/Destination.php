<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = ['name', 'location', 'description'];
    protected $table = 'destinations';
    
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}