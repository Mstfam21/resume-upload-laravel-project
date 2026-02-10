<?php

namespace App\Models\EducationMajor;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\EducationRecord\EducationRecord;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EducationMajor extends Model
{
    use SoftDeletes;

    public function educationRecords(): HasMany{
        return $this->hasMany(EducationRecord::class);
    }
}
