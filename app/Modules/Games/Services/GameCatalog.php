<?php

namespace App\Modules\Games\Services;

/**
 * Katalog game yang didukung ArenaHub.
 * Dipakai bersama oleh halaman publik, peserta, penyelenggara, dan admin
 * agar daftar game serta labelnya konsisten di seluruh aplikasi.
 */
class GameCatalog
{
    private const GAMES = [
        ['id' => 'mlbb', 'name' => 'Mobile Legends'],
        ['id' => 'valorant', 'name' => 'Valorant'],
        ['id' => 'efootball', 'name' => 'eFootball'],
    ];

    private const LABELS = [
        'mlbb' => 'Mobile Legends',
        'valorant' => 'Valorant',
        'efootball' => 'eFootball',
    ];

    private const POSTERS = [
        'mlbb' => 'images/posters/poster1.jpg',
        'valorant' => 'images/posters/poster2.jpg',
        'efootball' => 'images/posters/poster3.jpg',
    ];

    /**
     * Mengembalikan daftar game dalam format pilihan untuk form dan halaman publik.
     */
    public static function all(): array
    {
        return self::GAMES;
    }

    /**
     * Mengubah kode game menjadi label yang mudah dibaca.
     */
    public static function label(?string $game): string
    {
        return self::LABELS[$game] ?? strtoupper((string) $game);
    }

    /**
     * Mengembalikan path poster bawaan untuk game tertentu.
     */
    public static function posterFallback(?string $game): string
    {
        return self::POSTERS[$game] ?? 'images/posters/poster1.jpg';
    }
}
