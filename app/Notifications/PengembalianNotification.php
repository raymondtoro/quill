<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PengembalianNotification extends Notification
{
    use Queueable;

    public function __construct(
    public string $namaUser,
    public string $judulBuku,
    public ?string $avatar 
) {}

public function toDatabase($notifiable)
{
    return [
        'type' => 'pengembalian',
        'nama_user' => $this->namaUser,
        'judul_buku' => $this->judulBuku,
        'avatar' => $this->avatar,
        'message' => "{$this->namaUser} mengembalikan buku \"{$this->judulBuku}\""
    ];
}

    public function via($notifiable)
    {
        return ['database'];
    }
}