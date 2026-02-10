<?php

namespace App\Models\City;

use App\Models\Resume\Resume;
use App\Models\StudyRecord\StudyRecord;
use App\Models\TeachingRecord\TeachingRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use SoftDeletes;

    public function studyRecords(): HasMany{
        return $this->hasMany(StudyRecord::class, 'study_city_id');
    }

    public function TeachingRecords(): HasMany{
        return $this->hasMany(TeachingRecord::class, 'teaching_city_id');
    }

    public function resumeResidentCities(): HasMany{
        return $this->hasMany(Resume::class, 'resident_city_id');
    }

    public function resumeBirthCities(): HasMany{
        return $this->hasMany(Resume::class, 'birth_city_id');
    }
}
