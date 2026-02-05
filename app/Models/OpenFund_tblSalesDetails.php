<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenFund_tblSalesDetails extends Model
{
    use HasFactory;
    protected $table = 'OpenFund_tblSalesDetails';

    public function OpenFund_tblSales(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblSales::class,'SaleID', 'SaleID');
    }

    public function OpenFund_tblCertificateStatus(): BelongsTo
    {
        return $this->belongsTo(OpenFund_tblCertificateStatus::class,'CertificateStatusID', 'statusID');
    }

    public function OpenFund_tblRedemption(): HasMany
    {
        return $this->hasMany(OpenFund_tblRedemption::class);
    }
}
