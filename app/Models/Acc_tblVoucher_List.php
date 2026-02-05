<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Acc_tblVoucher_List extends Model
{
    use HasFactory;
    protected $table = 'Acc_tblVoucher_List';

    public function Acc_tblCOA(): BelongsTo
    {
        return $this->belongsTo(Acc_tblCOA::class,'COAID', 'COAID');
    }
}
