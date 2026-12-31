<?php
namespace App\Mail;
use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};
use Illuminate\Queue\SerializesModels;

class ClientLoginMail extends Mailable {
    use Queueable, SerializesModels;
    /** $password null হলে আগের অ্যাকাউন্ট — পুরোনো পাসওয়ার্ডই চলবে। */
    public function __construct(public Client $client, public ?string $password) {}
    public function envelope(): Envelope {
        return new Envelope(subject: 'ShayanPOS ক্লায়েন্ট লগইন তথ্য — '.$this->client->shop_name);
    }
    public function content(): Content {
        return new Content(view: 'emails.client-login', with: [
            'client' => $this->client, 'password' => $this->password,
            'loginUrl' => url('/login'),
        ]);
    }
}
