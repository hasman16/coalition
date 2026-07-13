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
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class)->orderBy('priority');
    }
}
