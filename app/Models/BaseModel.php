<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\FormatFields;


class BaseModel extends Model
{
    Use FormatFields;
    //
}
