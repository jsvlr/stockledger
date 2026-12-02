<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use LogicException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, HasAvatar, HasName
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, HasUuids, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'business_id',
        'name',
        'email',
        'password',
        'avatar_url',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // Only verified email can access the panel
        return $this->hasVerifiedEmail();
    }

    public function getFilamentName(): string|Htmlable
    {
        return $this->name;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url ? Storage::url($this->avatar_url) : null;
    }

    public function assignBusinessOwnerRole(): void
    {
        $businessId = $this->getAttribute('business_id');

        if (! \is_string($businessId) || $businessId === '') {
            throw new LogicException('A business is required before assigning the owner role.');
        }

        $permissions = Permission::query()
            ->where('guard_name', 'web')
            ->get();

        if ($permissions->isEmpty()) {
            throw new LogicException('Generate Filament Shield permissions before assigning the owner role.');
        }

        setPermissionsTeamId($businessId);

        $ownerRole = Role::findOrCreate('owner', 'web');
        $ownerRole->syncPermissions($permissions);
        $this->assignRole($ownerRole);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }
}
