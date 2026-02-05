<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenFund_tblCashDeposit_List extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblCashDeposit_List';

    public function Setup_tblFund_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblFund_List::class,'FundCOAID', 'FundCOAID');
    }

}
