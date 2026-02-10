<?php

namespace App\Models\PresenterType;

use App\Models\StudyRecord\StudyRecord;
use App\Models\TeachingRecord\TeachingRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PresenterType extends Model
{
    use SoftDeletes;

    public function teachingRecords(): HasMany{
        return $this->hasMany(TeachingRecord::class);
    }

    public function studyRecords(): HasMany{
        return $this->hasMany(StudyRecord::class);
    }
}
