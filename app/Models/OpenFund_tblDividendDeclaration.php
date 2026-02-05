<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenFund_tblDividendDeclaration extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblDividendDeclaration';

    public function OpenFund_tblDividendDetails(): HasMany
    {
        return $this->hasMany(OpenFund_tblDividendDetails::class);
    }

    public function Setup_tblFund_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblFund_List::class,'FundCOAID', 'FundCOAID');
    }
}
