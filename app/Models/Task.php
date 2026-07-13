<?php
// +------------------------------------------------------------------------+
// | @author Ahmadou Ndoung (hasman16)
// | @author_url 1: http://www.hasmandesign.com
// | @author_email: hasman16@gmail.com
// +------------------------------------------------------------------------+
// | Coalition Task Mgt- The Ultimate Task Management System for Laravel
// | Copyright (c) 2026 Hasman Design LLC. All rights reserved.
// +------------------------------------------------------------------------+

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $table = 'coalition';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'project_id',
        'name',
        'priority',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'priority' => 'integer',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
