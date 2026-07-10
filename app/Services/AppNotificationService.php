<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;

class AppNotificationService
{
    /**
     * Membuat satu notifikasi untuk user tertentu.
     */
    public static function send(
        User|int $user,
        string $title,
        string $message,
        string $type = 'info',
        ?string $link = null
    ): AppNotification {
        $userId = $user instanceof User ? $user->id : $user;

        return AppNotification::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    /**
     * Membuat notifikasi untuk semua admin.
     */
    public static function sendToAdmins(
        string $title,
        string $message,
        string $type = 'info',
        ?string $link = null
    ): void {
        User::where('role', 'admin')
            ->get()
            ->each(function (User $admin) use ($title, $message, $type, $link) {
                self::send(
                    $admin,
                    $title,
                    $message,
                    $type,
                    $link
                );
            });
    }

    /**
     * Membuat notifikasi untuk semua seller.
     */
    public static function sendToSellers(
        string $title,
        string $message,
        string $type = 'info',
        ?string $link = null
    ): void {
        User::where('role', 'seller')
            ->get()
            ->each(function (User $seller) use ($title, $message, $type, $link) {
                self::send(
                    $seller,
                    $title,
                    $message,
                    $type,
                    $link
                );
            });
    }

    /**
     * Mengambil jumlah notifikasi yang belum dibaca.
     */
    public static function unreadCount(User|int $user): int
    {
        $userId = $user instanceof User ? $user->id : $user;

        return AppNotification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Menandai semua notifikasi user sebagai sudah dibaca.
     */
    public static function markAllAsRead(User|int $user): void
    {
        $userId = $user instanceof User ? $user->id : $user;

        AppNotification::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }
}