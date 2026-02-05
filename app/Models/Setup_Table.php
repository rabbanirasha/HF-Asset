<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setup_Table extends Model
{
    protected $guarded = [];

    public static function table(string $table)
    {
        $instance = new static();
        return $instance->setTable($table)->newQuery();
    }
}
