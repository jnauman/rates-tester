<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    protected $table = 'college';

    // Disable default timestamps since the schema uses 'Created', 'Modified', 'Archived'
    public $timestamps = false;
}
