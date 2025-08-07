<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id', 'user_id', 'note', 'status'
    ];

// app/Models/Claim.php
public function user()
{
    return $this->belongsTo(User::class);
}

public function item()
{
    return $this->belongsTo(Item::class);
}

}
