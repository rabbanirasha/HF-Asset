<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payments_tblPayMode extends Model
{
    use HasFactory;
    protected $table = 'Payments_tblPayMode';

    public function Payments_tblInvestorPayments(): HasMany
    {
        return $this->hasMany(Payments_tblInvestorPayments::class);
    }
}
