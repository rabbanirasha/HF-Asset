<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CA_tblInstrumentDividendOperations extends Model
{
    use HasFactory;
    protected $table = 'CA_tblInstrumentDividendOperations';

    public function Stock_tblCaType(): BelongsTo
    {
        return $this->belongsTo(Stock_tblCaType::class,'CaTypeID', 'CaTypeID');
    }

    public function CA_tblCaTickets(): BelongsTo
    {
        return $this->belongsTo(CA_tblCaTickets::class,'DeclarationRecordID', 'RecordID');
    }

}
