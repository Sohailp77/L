<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'type', 'title', 'description', 'location', 'date', 'image', 'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function claims() {
        return $this->hasMany(Claim::class);
    }
}
