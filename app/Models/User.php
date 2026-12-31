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
        if (!$this->avatar) return null;
        // New uploads are stored as a data URI in the DB so git deploys
        // (which wipe public/uploads) can never delete the profile photo.
        if (str_starts_with($this->avatar, 'data:image/')) return $this->avatar;
        // Legacy file path: only use it while the file still exists.
        return file_exists(public_path($this->avatar)) ? asset($this->avatar) : null;
    }

    /** Live server-e migrate na choleo photo upload jeno kaj kore. */
    public static function ensureAvatarColumn(): void
    {
        try {
            $schema = \Illuminate\Support\Facades\Schema::class;
            if (!$schema::hasColumn('users', 'avatar')) {
                $schema::table('users', fn ($t) => $t->longText('avatar')->nullable());
            } elseif (!in_array($schema::getColumnType('users', 'avatar'), ['text', 'longtext', 'mediumtext'], true)) {
                // Widen the old varchar so the data-URI photo fits.
                $schema::table('users', fn ($t) => $t->longText('avatar')->nullable()->change());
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
