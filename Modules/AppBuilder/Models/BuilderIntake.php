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

    protected $fillable = ['source', 'local_id', 'project_uuid', 'request_id', 'group_name', 'status', 'text', 'summary', 'question', 'branch_url', 'events', 'publish_status', 'publish_note', 'publish_requested_at', 'point', 'work_id', 'approved_via', 'hidden'];

    protected $casts = ['local_id' => 'integer', 'request_id' => 'integer', 'events' => 'array', 'hidden' => 'boolean', 'publish_requested_at' => 'datetime'];

    public function work(): BelongsTo
    {
        return $this->belongsTo(BuilderWork::class, 'work_id');
    }

    /** A turned-down request is soft deleted and still says so. */
    public function request(): BelongsTo
    {
        return $this->belongsTo(BuilderRequest::class, 'request_id')->withTrashed();
    }

    /** The branch the worker pushes this work to, never the main one. */
    public function reviewBranch(): string
    {
        // requests built together share one branch, named by all their numbers
        $chat = $this->request?->project_id;
        $ids = $chat ? self::where('source', $this->source)->whereIn('request_id', BuilderRequest::where('project_id', $chat)->select('id'))->orderBy('local_id')->pluck('local_id')->all() : [];

        return 'musoftware/'.($this->source === 'whatsapp' ? 'wa' : $this->source).'-'.implode('-', $ids ?: [$this->local_id]);
    }
}
