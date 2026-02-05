<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpenFund_tblCertificateStatus extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblCertificateStatus';

    public function OpenFund_tblSalesDetails(): HasMany
    {
        return $this->hasMany(OpenFund_tblSalesDetails::class);
    }
}
