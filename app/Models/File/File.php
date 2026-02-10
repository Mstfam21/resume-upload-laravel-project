<?php

namespace App\Models\File;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use SoftDeletes;

    protected $fillable =
    [
        'mime_type',
        'size',
        'path',
        'type',
    ];


    public function model()
    {
        return $this->morphTo();
    }
}
