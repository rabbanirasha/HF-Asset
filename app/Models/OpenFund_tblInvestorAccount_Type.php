<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpenFund_tblInvestorAccount_Type extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblInvestorAccount_Type';

    public function OpenFund_tblInvestor_List(): HasMany
    {
        return $this->hasMany(OpenFund_tblInvestor_List::class);
    }
}
