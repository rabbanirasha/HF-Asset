<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Acc_tblCOA extends Model
{
    use HasFactory;
    protected $table = 'Acc_tblCOA';

    public function Acc_tblAccType(): BelongsTo
    {
        return $this->belongsTo(Acc_tblAccType::class,'AccTypeID', 'AccTypeID');
    }

    public function Acc_tblVoucher_List(): HasMany
    {
        return $this->hasMany(Acc_tblVoucher_List::class);
    }
}
