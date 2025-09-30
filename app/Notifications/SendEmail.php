<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendEmail extends Notification
{
    use Queueable;

    protected $transaction;

    // Konstruktor untuk inject data transaksi
    public function __construct($transaction)
    {
        $this->transaction = $transaction;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Pembayaran Berhasil')
            ->greeting('Halo, ' . $this->transaction->name . '!')
            ->line("Pembayaran sebesar Rp" . number_format($this->transaction->grandtotal, 0, ',', '.') . " kamu sudah kami terima.")
            ->action('Kunjungi Website', url('https://www.bromo.com/'))
            ->salutation('Salam Hangat, Garuda Konoha');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
