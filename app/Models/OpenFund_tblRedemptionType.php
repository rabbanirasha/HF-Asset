<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpenFund_tblRedemptionType extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblRedemptionType';

    public function OpenFund_tblRedemption(): HasMany
    {
        return $this->hasMany(OpenFund_tblRedemption::class);
    }
}
