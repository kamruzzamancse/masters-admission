<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id','program','transaction_id','status','additional_info','admission_card_number','approved_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
