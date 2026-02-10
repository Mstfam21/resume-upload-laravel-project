<?php

namespace App\Models\TeachingRecord;

use App\Models\City\City;
use App\Models\Resume\Resume;
use App\Models\TeachingLevel\TeachingLevel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\File\File;
use App\Models\PresenterType\PresenterType;

class TeachingRecord extends Model
{
    use SoftDeletes;

    protected $fillable =
    [
        'resume_id',
        'course_name',
        'started_at',
        'ended_at',
        'duration',
        'teaching_level_id',
        'presenter_type_id',
        'presenter_name',
        'teaching_city_id'
    ];


    public function resume(): BelongsTo{
        return $this->belongsTo(Resume::class);
    }

    public function teachingLevel(): BelongsTo{
        return $this->belongsTo(TeachingLevel::class);
    }

    public function presenterType(): BelongsTo{
        return $this->belongsTo(PresenterType::class);
    }

    public function teachingCity(): BelongsTo{
        return $this->belongsTo(City::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'model')->where('type', 'recordFile');
    }
}
