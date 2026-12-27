<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = ['module','feature','action','key','label'];
    public function roles(){
        return $this->belongsToMany(Role::class);
    }
}
