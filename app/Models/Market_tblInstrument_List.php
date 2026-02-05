<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Market_tblInstrument_List extends Model
{
    use HasFactory;
    protected $table = 'Market_tblInstrument_List';

    public function Trade_tblBuySell_Allocated_List(): HasMany
    {
        return $this->hasMany(Trade_tblBuySell_Allocated_List::class);
    }

    public function CA_tblCaTickets(): HasMany
    {
        return $this->hasMany(CA_tblCaTickets::class);
    }

    public function CA_tblReceived(): HasMany
    {
        return $this->hasMany(CA_tblReceived::class);
    }
}
