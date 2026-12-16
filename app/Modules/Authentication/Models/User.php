<?php

namespace App\Modules\Authentication\Models;

use App\Modules\ActivityLogs\Models\ActivityLog;
use App\Modules\Notifications\Models\AppNotification;
use App\Modules\Payments\Models\Wallet;
use App\Modules\Registrations\Models\Registration;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // field yang boleh diisi waktu register
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'roles',
        'phone',
        'game_id',
        'nickname',
        'position',
    ];

    // password jangan ditampilkan
    protected $hidden = ['password'];

    // password otomatis di-hash
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'roles' => 'array',
        ];
    }

    // gabungkan roles (array) dan role utama jadi satu daftar
    public function allRoles(): array
    {
        $roles = $this->roles;

        if (is_string($roles)) {
            $roles = array_filter(array_map('trim', explode(',', $roles)));
        }

        if (! is_array($roles) || $roles === []) {
            $roles = $this->role ? [$this->role] : [];
        }

        return array_values(array_unique(array_filter($roles)));
    }

    public function hasRole(string $role): bool
    {
        return in_array($role, $this->allRoles(), true);
    }

    // lolos kalau user punya SATU SAJA dari daftar role
    public function hasAnyRole(array $roles): bool
    {
        return (bool) array_intersect($roles, $this->allRoles());
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function notifications()
    {
        return $this->hasMany(AppNotification::class);
    }

    public function activities()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class)->latest();
    }
}
