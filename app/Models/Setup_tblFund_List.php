<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setup_tblFund_List extends Model
{
    use HasFactory;
    protected $table = 'Setup_tblFund_List';

    public function Fdr_tblFdrOrder_List(): HasMany
    {
        return $this->hasMany(Fdr_tblFdrOrder_List::class);
    }

    public function OpenFund_tblDividendDeclaration(): HasMany
    {
        return $this->hasMany(OpenFund_tblDividendDeclaration::class);
    }

    public function OpenFund_tblSales(): HasMany
    {
        return $this->hasMany(OpenFund_tblSales::class);
    }

    public function Trade_tblBuySell_Allocated_List(): HasMany
    {
        return $this->hasMany(Trade_tblBuySell_Allocated_List::class);
    }

    public function vw_fundPortfolio(): HasMany
    {
        return $this->hasMany(vw_fundPortfolio::class);
    }

    public function Setup_tblFund_Expanse(): HasMany
    {
        return $this->hasMany(Setup_tblFund_Expanse::class);
    }

    public function CA_tblReceived(): HasMany
    {
        return $this->hasMany(CA_tblReceived::class);
    }

    public function Acc_tblCheque_Received(): HasMany
    {
        return $this->hasMany(Acc_tblCheque_Received::class);
    }

    public function Acc_tblChequePayment(): HasMany
    {
        return $this->hasMany(Acc_tblChequePayment::class);
    }

    public function OpenFund_tblCashDeposit_List(): HasMany
    {
        return $this->hasMany(OpenFund_tblCashDeposit_List::class);
    }

    public function EOD_Fund_Summary(): HasMany
    {
        return $this->hasMany(EOD_Fund_Summary::class);
    }    
}
