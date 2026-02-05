<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenFund_tblInvestor_List extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblInvestor_List';

    public function OpenFund_tblDividendDetails(): HasMany
    {
        return $this->hasMany(OpenFund_tblDividendDetails::class);
    }

    public function OpenFund_tblSales(): HasMany
    {
        return $this->hasMany(OpenFund_tblSales::class);
    }

    public function OpenFund_tblInvestorAccount_Type(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblInvestorAccount_Type::class,'AccountTypeID', 'AccountTypeID');
    }

    public function Setup_tblBank_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblBank_List::class,'BankID', 'BankID');
    }
}
