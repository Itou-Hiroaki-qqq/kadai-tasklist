<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    //一括代入を許可するカラム
    protected $fillable = ['content', 'status', 'user_id'];

     // Task は User に属する
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
