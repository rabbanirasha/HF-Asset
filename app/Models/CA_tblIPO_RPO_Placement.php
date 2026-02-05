<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CA_tblIPO_RPO_Placement extends Model
{
    use HasFactory;
    protected $table = 'CA_tblIPO_RPO_Placement';

    public function Setup_tblFund_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblFund_List::class,'FundCOAID', 'FundCOAID');
    }

    public function Market_tblInstrument_List(): BelongsTo
    {
        return $this->belongsTo(Market_tblInstrument_List::class,'InstrumentID', 'InstrumentID');
    }
}
