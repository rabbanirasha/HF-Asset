<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Acc_tblChequeStatus extends Model
{
    use HasFactory;
    protected $table = 'Acc_tblChequeStatus';

    public function Acc_tblCheque_Received(): HasMany
    {
        return $this->hasMany(Acc_tblCheque_Received::class);
    }

    public function Acc_tblChequePayment(): HasMany
    {
        return $this->hasMany(Acc_tblChequePayment::class);
    }
}
