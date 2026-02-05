<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpenFund_tblOrderStatus extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblOrderStatus';

    public function OpenFund_tblSales(): HasMany
    {
        return $this->hasMany(OpenFund_tblSales::class);
    }
}
