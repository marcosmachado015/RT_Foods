<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['number', 'seats', 'area'])]
class SalonTable extends Model
{
    protected $table = 'salon_tables';
}
