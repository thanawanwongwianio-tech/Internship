<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EnrollmentStatusMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    // ประกาศตัวแปรที่เราจะส่งเข้าไปในอีเมล
    public $user;
    public $courseName;
    public $statusType; // เช่น 'approved', 'rejected', 'registered'
    public $note; // เหตุผลที่ไม่อนุมัติ (ถ้ามี)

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
        // ตั้งชื่อหัวข้ออีเมลให้เปลี่ยนไปตามสถานะ
        $subject = 'อัปเดตสถานะการลงทะเบียน: ' . $this->courseName;
        if ($this->statusType == 'approved') {
            $subject = '🎉 อนุมัติการลงทะเบียน: ' . $this->courseName;
        } elseif ($this->statusType == 'rejected') {
            $subject = 'แจ้งผลการลงทะเบียน: ' . $this->courseName;
        } elseif ($this->statusType == 'registered') {
            $subject = 'ลงทะเบียนสำเร็จ: ' . $this->courseName;
        } elseif ($this->statusType == 'canceled') {
            $subject = 'ยกเลิกการลงทะเบียน: ' . $this->courseName;
        }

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
            view: 'emails.enrollment_status', // 👈 เปลี่ยนตรงนี้ให้ตรงกับชื่อไฟล์ view ของเรา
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
