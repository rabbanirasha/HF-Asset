<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CA_tblStockInv extends Model
{
    use HasFactory;
    protected $table = 'CA_tblStockInv';

    public function Market_tblInstrument_List(): BelongsTo
    {
        return $this->belongsTo(Market_tblInstrument_List::class,'InstrumentID', 'InstrumentID');
    }

    public function Stock_tblCaType(): BelongsTo
    {
        return $this->belongsTo(Stock_tblCaType::class,'CaTypeID', 'CaTypeID');
    }

}
