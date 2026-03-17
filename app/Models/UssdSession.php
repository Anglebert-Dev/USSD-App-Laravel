<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UssdSession extends Model
{
    protected $fillable = [
        'session_id',
        'phone_number',
        'current_step',
        'data',
        'is_authenticated',
        'user_id',
    ];

    protected $casts = [
        'data'             => 'array',
        'is_authenticated' => 'boolean',
    ];

   
    public static function findOrCreate(string $sessionId, string $phone): self
    {
        return self::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'phone_number'     => $phone,
                'current_step'     => 'welcome',
                'data'             => [],
                'is_authenticated' => false,
            ]
        );
    }

  
    public function setStep(string $step): void
    {
        $this->current_step = $step;
        $this->save();
    }

    public function remember(string $key, mixed $value): void
    {
        $data        = $this->data ?? [];
        $data[$key]  = $value;
        $this->data  = $data;
        $this->save();
    }

    public function recall(string $key, mixed $default = null): mixed
    {
        return ($this->data ?? [])[$key] ?? $default;
    }

    public function authenticate(User $user): void
    {
        $this->user_id         = $user->id;
        $this->is_authenticated = true;
        $this->save();
        $this->setRelation('user', $user);
    }

    public function isAuthenticated(): bool
    {
        return $this->is_authenticated && $this->user_id !== null;
    }


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
