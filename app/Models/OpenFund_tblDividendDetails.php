<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenFund_tblDividendDetails extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblDividendDetails';

    public function OpenFund_tblDividendDeclaration(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblDividendDeclaration::class,'DividendCOAID', 'DividendCOAID');
    }

    public function OpenFund_tblInvestor_List(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblInvestor_List::class,'InvestorID', 'RegistrationID');
    }
}
