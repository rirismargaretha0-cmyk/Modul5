<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\Relations\BelongsTo; 

class Ticket extends Model
{
    protected $fillable = ['destination_id', 'type', 'price', 'valid_until'];
    protected $table = 'tickets';
    
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}