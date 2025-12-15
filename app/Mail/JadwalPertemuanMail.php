<?php

namespace App\Mail;

use App\Models\Pengaduan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JadwalPertemuanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $aduan;

    public function __construct(Pengaduan $aduan)
    {
        $this->aduan = $aduan;
    }

    public function build()
    {
        return $this->subject('Jadwal Pertemuan Pengaduan Anda')
                    ->view('emails.jadwal_pertemuan');
    }
}
