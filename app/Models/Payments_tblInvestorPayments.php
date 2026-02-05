<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payments_tblInvestorPayments extends Model
{
    use HasFactory;
    protected $table = 'Payments_tblInvestorPayments';

    public function Payments_tblPayMode(): BelongsTo
    {
        return $this->belongsTo(Payments_tblPayMode::class,'PayModeID', 'PayModeID');
    }

    public function Acc_tblPaymentType(): BelongsTo
    {
        return $this->belongsTo(Acc_tblPaymentType::class,'PaymentTypeID', 'PaymentTypeID');
    }
}
