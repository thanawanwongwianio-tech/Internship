<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrainingResultMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $user;
    public $courseName;
    public $statusType; // 'passed' (ผ่าน) หรือ 'failed' (ไม่ผ่าน)
    public $note;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $courseName, $statusType, $note)
    {
        $this->user = $user;
        $this->courseName = $courseName;
        $this->statusType = $statusType;
        $this->note = $note;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // เปลี่ยนหัวข้ออีเมลตามผลลัพธ์
        $subject = 'แจ้งผลการฝึกอบรม: ' . $this->courseName;

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.training_result', // 🟢 ชี้ไปที่ไฟล์ View ตัวใหม่
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
