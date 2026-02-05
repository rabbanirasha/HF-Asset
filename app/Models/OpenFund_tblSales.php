<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpenFund_tblSales extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblSales';

    public function Setup_tblFund_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblFund_List::class,'FundCOAID', 'FundCOAID');
    }

    public function OpenFund_tblInvestor_List(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblInvestor_List::class,'RegistrationID', 'RegistrationID');
    }

    public function OpenFund_tblOrderStatus(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblOrderStatus::class,'orderStatusID', 'orderStatusID');
    }
    
    public function OpenFund_tblSalesDetails(): HasMany
    {
        return $this->hasMany(OpenFund_tblSalesDetails::class);
    }

}
