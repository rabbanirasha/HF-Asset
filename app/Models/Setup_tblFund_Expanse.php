<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Setup_tblFund_Expanse extends Model
{
    use HasFactory;
    protected $table = 'Setup_tblFund_Expanse';

    public function Setup_tblFund_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblFund_List::class,'FundCOAID', 'FundCOAID');
    }

    public function Setup_tblExpanse_Type(): BelongsTo
    {
        return $this->belongsTo(Setup_tblExpanse_Type::class,'ExpanseTypeID', 'RecordID');
    }
}
