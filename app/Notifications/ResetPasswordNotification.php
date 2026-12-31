<?php
namespace App\Notifications;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ResetPasswordNotification extends Notification {
    public function __construct(private string $token) {}
    public function via(object $notifiable): array { return ['mail']; }
    public function toMail(object $notifiable): MailMessage {
        $url = url('/reset-password/'.$this->token.'?email='.urlencode($notifiable->email));
        $minutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire', 60);
        return (new MailMessage)
            ->subject('ShayanPOS — পাসওয়ার্ড রিসেট করুন')
            ->greeting('আসসালামু আলাইকুম '.$notifiable->name.',')
            ->line('আপনার ShayanPOS অ্যাকাউন্টের পাসওয়ার্ড রিসেট করার অনুরোধ পেয়েছি।')
            ->action('নতুন পাসওয়ার্ড সেট করুন', $url)
            ->line("এই লিংকটি {$minutes} মিনিট পর্যন্ত কাজ করবে।")
            ->line('আপনি অনুরোধ না করে থাকলে এই ইমেইলটি উপেক্ষা করুন — আপনার পাসওয়ার্ড বদলাবে না।')
            ->salutation('ধন্যবাদ, ShayanPOS টিম');
    }
}
