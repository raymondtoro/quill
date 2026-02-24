<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PinjamanStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $status, // disetujui / ditolak
        public string $judulBuku,
        public string $adminName,
        public string $adminRole,
        public ?string $adminAvatar
    ) {}

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'status' => $this->status,
            'judul_buku' => $this->judulBuku,
            'admin_name' => $this->adminName,
            'admin_role' => $this->adminRole,
            'avatar' => $this->adminAvatar,
            'message' => $this->status === 'disetujui'
                ? 'Telah mengizinkan anda untuk meminjam buku "' . $this->judulBuku . '"'
                : 'Menolak permintaan peminjaman',
        ];
    }
}