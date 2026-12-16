<?php

namespace App\Modules\Participants\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Notifications\Services\NotificationService;
use Illuminate\Http\Request;

/**
 * Menangani aksi notifikasi milik peserta.
 */
class ParticipantNotificationController extends Controller
{
    public function __construct(
        private NotificationService $notifications,
    ) {}

    /**
     * Menandai semua notifikasi peserta yang sedang login sebagai sudah dibaca.
     */
    public function markRead(Request $request)
    {
        $this->notifications->markAllReadFor($request->user());

        return response()->json(['ok' => true]);
    }
}
