<?php

namespace Modules\AppBuilder\Models;

use Illuminate\Database\Eloquent\Model;

/** One request the build machine took in outside the site, as it was last reported. */
class BuilderIntake extends Model
{
    protected $table = 'builder_intake_requests';

    protected $fillable = ['source', 'local_id', 'project_uuid', 'group_name', 'status', 'text', 'summary', 'question', 'branch_url'];

    protected $casts = ['local_id' => 'integer'];
}
