<?php

use App\Models\User;
use Filament\Notifications\Auth\ResetPassword;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

it('uses the configured sender or the site fallback for password reset mail', function (string $address, string $sender) {
    $server = $_SERVER;
    try {
        $_SERVER['MAIL_FROM_ADDRESS'] = $address;
        $mailConfig = require config_path('mail.php');
    } finally {
        $_SERVER = $server;
    }

    config([
        'mail.default' => 'array',
        'mail.from' => $mailConfig['from'],
    ]);

    $user = new User(['email' => 'user@example.com']);
    $notification = new ResetPassword('test-token');
    $notification->url = 'https://example.com/reset-password';

    Notification::sendNow($user, $notification);

    $message = Mail::mailer('array')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();

    expect($message->getFrom()[0]->getAddress())->toBe($sender);
})->with([
    'null address' => ['null', 'anodynehq@gmail.com'],
    'blank address' => ['', 'anodynehq@gmail.com'],
    'whitespace-only address' => ['   ', 'anodynehq@gmail.com'],
    'configured address' => ['sender@example.com', 'sender@example.com'],
]);
