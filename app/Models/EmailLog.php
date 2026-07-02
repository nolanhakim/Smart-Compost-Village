<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmailLog extends Model
{
    protected $fillable = [
        'sender_id',
        'sender_name',
        'recipient_email',
        'recipient_name',
        'subject',
        'title',
        'message',
        'type',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Helper to log an email transmission.
     */
    public static function log(
        ?int $senderId,
        string $senderName,
        string $recipientEmail,
        string $recipientName,
        string $subject,
        string $title,
        string $message,
        string $type
    ) {
        return self::create([
            'sender_id' => $senderId,
            'sender_name' => $senderName,
            'recipient_email' => $recipientEmail,
            'recipient_name' => $recipientName,
            'subject' => $subject,
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }
}
