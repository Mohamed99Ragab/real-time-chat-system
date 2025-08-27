<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['user_id','body','file_name','file_path','file_mime','file_size'];

    protected $appends = ['file_url'];

    protected $casts = [
        'created_at'=>'datetime'
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? asset('storage/'.$this->file_path) : null;
    }


  
}
