<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Acc_tblCheque_Received extends Model
{
    use HasFactory;
    protected $table = 'Acc_tblCheque_Received';

    public function Setup_tblFund_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblFund_List::class,'AccCompanyID', 'FundCOAID');
    }

    public function Acc_tblChequePaymentType(): BelongsTo
    {
        return $this->belongsTo(Acc_tblChequePaymentType::class,'ChequePaymentTypeID', 'ChequePaymentTypeID');
    }

    public function Acc_tblChequeStatus(): BelongsTo
    {
        return $this->belongsTo(Acc_tblChequeStatus::class,'StatusID', 'StatusID');
    }
}
