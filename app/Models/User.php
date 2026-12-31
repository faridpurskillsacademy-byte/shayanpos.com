<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'phone', 'avatar'])]
#[Hidden(['password','role','phone', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    public function avatarUrl(): ?string
    {
        return $this->avatar ? asset($this->avatar) : null;
    }

    /** Live server-e migrate na choleo photo upload jeno kaj kore. */
    public static function ensureAvatarColumn(): void
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'avatar')) {
                \Illuminate\Support\Facades\Schema::table('users', fn ($t) => $t->string('avatar')->nullable());
            }
        } catch (\Throwable $e) {
            // migration file-o ache; ekhane fail hole save-e error dekhabe
        }
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\ResetPasswordNotification($token));
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
