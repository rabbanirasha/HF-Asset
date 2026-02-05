<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Setup_tblBankBranch_List extends Model
{
    use HasFactory;
    protected $table = 'Setup_tblBankBranch_List';

    public function Fdr_tblFdrOrder_List(): HasMany
    {
        return $this->hasMany(Fdr_tblFdrOrder_List::class);
    }
}
