<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CA_tblCaTickets extends Model
{
    use HasFactory;
    protected $table = 'CA_tblCaTickets';

    public function CA_tblActionStatus(): BelongsTo
    {
        return $this->belongsTo(CA_tblActionStatus::class,'ActionStatusID', 'ActionStatusID');
    }

    public function Market_tblInstrument_List(): BelongsTo
    {
        return $this->belongsTo(Market_tblInstrument_List::class,'InstrumentID', 'InstrumentID');
    }

    public function Stock_tblCaType(): BelongsTo
    {
        return $this->belongsTo(Stock_tblCaType::class,'CaTypeID', 'CaTypeID');
    }

    public function CA_tblInstrumentDividendOperations(): HasMany
    {
        return $this->hasMany(CA_tblInstrumentDividendOperations::class);
    }
}
