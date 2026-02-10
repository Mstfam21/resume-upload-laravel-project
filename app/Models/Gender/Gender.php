<?php

namespace App\Models\Gender;

use App\Models\Resume\Resume;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Gender extends Model
{
    use SoftDeletes;

    public function resumes(): HasMany{
        return $this->hasMany(Resume::class);
    }
}