<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectStencil extends Model
{
    protected $table = 'project_stencils';

    protected $fillable = ['name', 'steps', 'typical_days', 'active'];

    protected $casts = ['active' => 'boolean'];
}
