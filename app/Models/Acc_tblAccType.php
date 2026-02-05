<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Acc_tblAccType extends Model
{
    use HasFactory;
    protected $table = 'Acc_tblAccType';

    public function Acc_tblCOA(): HasMany
    {
        return $this->hasMany(Acc_tblCOA::class);
    }
}
