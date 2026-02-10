<?php

namespace App\Models\Resume;

use App\Models\CompileTranslationRecord\CompileTranslationRecord;
use App\Models\EducationRecord\EducationRecord;
use App\Models\Gender\Gender;
use App\Models\StudyRecord\StudyRecord;
use App\Models\TeachingRecord\TeachingRecord;
use App\Models\City\City;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resume extends Model
{
    use SoftDeletes;

    protected $fillable =
    [
        'first_name',
        'last_name',
        'father_name',
        'gender_id',
        'username',
        'phone',
        'resident_city_id',
        'birth_city_id',
        'birth_date',
        'address',
        'zipcode',
    ];

    public function gender(): BelongsTo{
        return $this->belongsTo(Gender::class);
    }

    public function educationRecords(): HasMany{
        return $this->hasMany(EducationRecord::class);
    }

    public function teachingRecords(): HasMany{
        return $this->hasMany(TeachingRecord::class);
    }

    public function studyRecords(): HasMany{
        return $this->hasMany(StudyRecord::class);
    }

    public function compilationTranslationRecords(): HasMany{
        return $this->hasMany(CompileTranslationRecord::class);
    }

    public function residentCity(): BelongsTo{
        return $this->belongsTo(City::class, 'resident_city_id');
    }

    public function birthCity(): BelongsTo{
        return $this->belongsTo(City::class, 'birth_city_id');
    }

}
