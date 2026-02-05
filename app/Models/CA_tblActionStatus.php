<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CA_tblActionStatus extends Model
{
    use HasFactory;
    protected $table = 'CA_tblActionStatus';

    public function CA_tblCaTickets(): HasMany
    {
        return $this->hasMany(CA_tblCaTickets::class);
    }
}
