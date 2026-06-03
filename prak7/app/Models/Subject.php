<?php 
protected $fillable = ['name', 'sks', 'day', 'start_time', 'end_time', 'room'];

// Aksesor untuk menampilkan jadwal
public function getScheduleAttribute()
{
    if (!$this->day || !$this->start_time) {
        return 'Jadwal belum diatur';
    }
    return sprintf(
        '%s, %s - %s (Ruang %s)',
        $this->day,
        \Carbon\Carbon::parse($this->start_time)->format('H:i'),
        \Carbon\Carbon::parse($this->end_time)->format('H:i'),
        $this->room ?? '-'
    );
}