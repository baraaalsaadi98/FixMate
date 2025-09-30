<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class VerificationCode extends Model
{use HasFactory;
    protected $fillable = ['user_id','phone','code','type','resend_count','last_sent_at','expires_at'];

    protected $casts = [
        'last_sent_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function isExpired(): bool
{
    return $this->expires_at && $this->expires_at->isPast();
}
public function incrementResend(): void
{
    $this->update([
        'resend_count' => $this->resend_count + 1,
        'last_sent_at' => now(),
        'expires_at'   => now()->addMinutes(5),
    ]);
}

}
