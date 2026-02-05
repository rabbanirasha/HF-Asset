<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Acc_tblPaymentType extends Model
{
    use HasFactory;
    protected $table = 'Acc_tblPaymentType';

    public function OpenFund_tblRedemption(): HasMany
    {
        return $this->hasMany(OpenFund_tblRedemption::class);
    }

    public function Payments_tblInvestorPayments(): HasMany
    {
        return $this->hasMany(Payments_tblInvestorPayments::class);
    }
}
