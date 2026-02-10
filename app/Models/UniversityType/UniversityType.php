<?php

namespace App\Models\UniversityType;

use App\Models\EducationRecord\EducationRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class UniversityType extends Model
{
    use SoftDeletes;


    public function educationRecords(): HasMany{
        return $this->hasMany(EducationRecord::class);
    }
}
