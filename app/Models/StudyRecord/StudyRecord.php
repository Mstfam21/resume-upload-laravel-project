<?php

namespace App\Models\StudyRecord;

use App\Models\City\City;
use App\Models\PresenterType\PresenterType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Resume\Resume;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\File\File;

class StudyRecord extends Model
{
    use SoftDeletes;

    protected $fillable =
    [
        'resume_id',
        'course_name',
        'started_at',
        'ended_at',
        'duration',
        'presenter_type_id',
        'presenter_name',
        'study_city_id'
    ];


    public function resume(): BelongsTo{
        return $this->belongsTo(Resume::class);
    }

    public function presenterType(): BelongsTo{
        return $this->belongsTo(PresenterType::class);
    }

    public function studyCity(): BelongsTo{
        return $this->belongsTo(City::class, 'study_city_id');
    }

    public function file()
    {
        return $this->morphOne(File::class, 'model')->where('type', 'recordFile');
    }

}
