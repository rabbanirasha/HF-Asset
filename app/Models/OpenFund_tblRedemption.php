<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenFund_tblRedemption extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblRedemption';

    public function OpenFund_tblSalesDetails(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblSalesDetails::class,'SaleDetailsID', 'RecordID');
    }

    public function OpenFund_tblRedemptionType(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblRedemptionType::class,'RedemptionTypeID', 'RedemptionTypeID');
    }

    public function Acc_tblPaymentType(): BelongsTo
    {
        return $this->belongsTo(Acc_tblPaymentType::class,'PaymentTypeID', 'PaymentTypeID');
    }
}
