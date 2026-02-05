<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fdr_tblFdrOrder_List extends Model
{
    use HasFactory;
    protected $table = 'Fdr_tblFdrOrder_List';
    
    public function Setup_tblFund_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblFund_List::class,'FundCOAID', 'FundCOAID');
    }

    public function Setup_tblBank_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblBank_List::class,'BankID', 'BankID');
    }

    public function Setup_tblBankBranch_List(): BelongsTo
    {
        return $this->belongsTo(Setup_tblBankBranch_List::class,'BankBranchID', 'BankBranchID');
    }
}
