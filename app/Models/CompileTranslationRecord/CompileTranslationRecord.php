<?php

namespace App\Models\CompileTranslationRecord;

use App\Models\LectureType\LectureType;
use App\Models\Resume\Resume;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\File\File;

class CompileTranslationRecord extends Model
{
    use SoftDeletes;

    protected $fillable =
    [
        'resume_id',
        'lecture_name',
        'lecture_type_id',
        'publish_year',
        'publisher'
    ];

    public function resume(): BelongsTo{
        return $this->belongsTo(Resume::class);
    }
    
    public function lectureType(): BelongsTo{
        return $this->belongsTo(LectureType::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'model')->where('type', 'lectureFile');
    }

}
