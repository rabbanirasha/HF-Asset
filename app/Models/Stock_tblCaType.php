<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stock_tblCaType extends Model
{
    use HasFactory;
    protected $table = 'Stock_tblCaType';

    public function CA_tblCaTickets(): HasMany
    {
        return $this->hasMany(CA_tblCaTickets::class);
    }

    public function CA_tblInstrumentDividendOperations(): HasMany
    {
        return $this->hasMany(CA_tblInstrumentDividendOperations::class);
    }

    public function CA_tblReceived(): HasMany
    {
        return $this->hasMany(CA_tblReceived::class);
    }

    
}
