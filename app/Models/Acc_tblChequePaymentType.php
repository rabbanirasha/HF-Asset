<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Acc_tblChequePaymentType extends Model
{
    use HasFactory;
    protected $table = 'Acc_tblChequePaymentType';

    public function Acc_tblCheque_Received(): HasMany
    {
        return $this->hasMany(Acc_tblCheque_Received::class);
    }

    public function Acc_tblChequePayment(): HasMany
    {
        return $this->hasMany(Acc_tblChequePayment::class);
    }
}
