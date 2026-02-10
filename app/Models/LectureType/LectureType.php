<?php

namespace App\Models\LectureType;

use Illuminate\Database\Eloquent\Model;
use App\Models\CompileTranslationRecord\CompileTranslationRecord;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LectureType extends Model
{

    use SoftDeletes;

    public function compileTranslationRecords(): HasMany{
        return $this->hasMany(CompileTranslationRecord::class);
    }
}
