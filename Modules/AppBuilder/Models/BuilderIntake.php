<?php

namespace Modules\AppBuilder\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One request the build machine took in outside the site. `request_id` is its request in the work chat under the
 * project; `status` and `question` are what the owner was last told, the real state comes from the request itself.
 */
class BuilderIntake extends Model
{
    protected $table = 'builder_intake_requests';

    protected $fillable = ['source', 'local_id', 'project_uuid', 'request_id', 'group_name', 'status', 'text', 'summary', 'question', 'branch_url', 'events', 'publish_status', 'publish_note', 'publish_requested_at'];

    protected $casts = ['local_id' => 'integer', 'request_id' => 'integer', 'events' => 'array', 'publish_requested_at' => 'datetime'];

    /** A turned-down request is soft deleted and still says so. */
    public function request(): BelongsTo
    {
        return $this->belongsTo(BuilderRequest::class, 'request_id')->withTrashed();
    }

    /** The branch the worker pushes this work to, never the main one. */
    public function reviewBranch(): string
    {
        return 'musoftware/'.($this->source === 'whatsapp' ? 'wa' : $this->source).'-'.$this->local_id;
    }
}
