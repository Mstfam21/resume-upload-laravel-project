<?php

namespace App\Models\EducationRecord;

use App\Models\EducationGroup\EducationGroup;
use App\Models\EducationLevel\EducationLevel;
use App\Models\EducationMajor\EducationMajor;
use App\Models\Resume\Resume;
use App\Models\UniversityType\UniversityType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\File\File;

class EducationRecord extends Model
{
    use SoftDeletes;

    protected $fillable =
    [
        'resume_id',
        'education_level_id',
        'education_group_id',
        'education_major_id',
        'university_type_id'
    ];


    public function resume(): BelongsTo{
        return $this->belongsTo(Resume::class);
    }

    public function universityType(): BelongsTo{
        return $this->belongsTo(UniversityType::class);
    }

    public function educationGroup(): BelongsTo{
        return $this->belongsTo(EducationGroup::class);
    }

    public function educationLevel(): BelongsTo{
        return $this->belongsTo(EducationLevel::class);
    }

    public function educationMajor(): BelongsTo{
        return $this->belongsTo(EducationMajor::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'model')->where('type', 'degreeFile');
    }

}
