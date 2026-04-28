<?php

namespace App\Mail;

use App\Models\Patient;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $patient;
    public $status;
    public $doctor;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct(Patient $patient, string $status, $doctor = null, $reason = null)
    {
        $this->patient = $patient;
        $this->status = $status; // 'confirmed' or 'cancelled'
        $this->doctor = $doctor;
        $this->reason = $reason;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = ($this->status === 'confirmed') ? 'Appointment Confirmed' : 'Appointment Cancelled';
        
        return $this->subject($subject)
                    ->view('emails.patient_status_update');
    }
}
?>
