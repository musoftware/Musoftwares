<?php

namespace Modules\AppBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One file of the owner's work on a project: the requests about the same part of the program, as one history. */
class BuilderWork extends Model
{
    protected $table = 'builder_works';

    protected $fillable = ['project_id', 'title', 'auto_title'];

    protected $casts = ['auto_title' => 'boolean'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(BuilderProject::class, 'project_id');
    }

    /** @return HasMany<BuilderIntake, $this> */
    public function intakes(): HasMany
    {
        return $this->hasMany(BuilderIntake::class, 'work_id')->orderBy('local_id');
    }
}
