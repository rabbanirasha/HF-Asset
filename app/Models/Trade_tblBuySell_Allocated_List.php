<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trade_tblBuySell_Allocated_List extends Model
{
    use HasFactory;
    protected $table = 'Trade_tblBuySell_Allocated_List';

    public function Market_tblInstrument_List(): BelongsTo
    {
        return $this->belongsTo(Market_tblInstrument_List::class,'InstrumentID', 'InstrumentID');
    }

    public function Setup_tblFund_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblFund_List::class,'FundCOAID', 'FundCOAID');
    }
}
