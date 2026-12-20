<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /**
     * Settings use the key column as their primary key.
     */
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;
}
