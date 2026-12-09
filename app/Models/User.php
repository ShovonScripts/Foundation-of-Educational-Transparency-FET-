<?php

declare(strict_types=1);

namespace App\Models;

use App\Notifications\VerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Spatie\Permission\Traits\HasRoles;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection|PenFeedPost[] $penFeedPosts
 * @property-read Collection|PenFeedLike[] $penFeedLikes
 * @property-read Collection|PenFeedComment[] $penFeedComments
 * @property-read Collection|BlogLike[] $blogLikes
 * @property-read Collection|BlogComment[] $blogComments
 * @property-read Collection|ActivityLog[] $activityLogs
 */
class User extends Authenticatable implements MustVerifyEmailContract
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, MustVerifyEmail, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => 'string',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmail);
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function scopeAdmins(Builder $query): void
    {
        $query->where('role', 'admin');
    }

    public function scopeUsers(Builder $query): void
    {
        $query->where('role', 'user');
    }

    public function blogLikes(): HasMany
    {
        return $this->hasMany(BlogLike::class);
    }

    public function blogComments(): HasMany
    {
        return $this->hasMany(BlogComment::class);
    }

    public function penFeedPosts(): HasMany
    {
        return $this->hasMany(PenFeedPost::class);
    }

    public function penFeedLikes(): HasMany
    {
        return $this->hasMany(PenFeedLike::class);
    }

    public function penFeedComments(): HasMany
    {
        return $this->hasMany(PenFeedComment::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
