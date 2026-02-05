<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Setup_tblExpanse_Type extends Model
{
    use HasFactory;
    protected $table = 'Setup_tblExpanse_Type';

    public function Setup_tblFund_Expanse(): HasMany
    {
        return $this->hasMany(Setup_tblFund_Expanse::class);
    }
}
