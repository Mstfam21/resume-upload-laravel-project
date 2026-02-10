<?php

namespace App\Models\TeachingLevel;

use App\Models\TeachingRecord\TeachingRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeachingLevel extends Model
{
    use SoftDeletes;


    public function teachingRecords(): HasMany{
        return $this->hasMany(TeachingRecord::class);
    }
}
