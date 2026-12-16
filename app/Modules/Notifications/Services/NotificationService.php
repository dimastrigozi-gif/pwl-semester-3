<?php

namespace App\Modules\Notifications\Services;

use App\Modules\Authentication\Models\User;
use App\Modules\Notifications\Models\AppNotification;
use Illuminate\Database\Eloquent\Collection;

/**
 * Layanan notifikasi pengguna.
 * Menyatukan query notifikasi berdasarkan user/email dan pembuatan notifikasi
 * agar domain lain tidak menulis query yang sama berulang kali.
 */
class NotificationService
{
    /**
     * Mengambil notifikasi terbaru milik user (berdasarkan user_id atau email penerima).
     */
    public function forUser(User $user, int $limit = 10): Collection
    {
        return AppNotification::where(function ($query) use ($user) {
            $query->where('user_id', $user->id);
            if (! empty($user->email)) {
                $query->orWhere('recipient_email', $user->email);
            }
        })
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Menandai seluruh notifikasi user yang belum dibaca sebagai sudah dibaca.
     */
    public function markAllReadFor(User $user): int
    {
        return AppNotification::where(function ($query) use ($user) {
            $query->where('user_id', $user->id);
            if (! empty($user->email)) {
                $query->orWhere('recipient_email', $user->email);
            }
        })
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Membuat satu notifikasi baru.
     */
    public function create(array $attributes): AppNotification
    {
        return AppNotification::create($attributes);
    }
}
