<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookRequest extends Model
{
    protected $fillable = [
        'requester_name',
        'email',
        'student_id',
        'book_title',
        'author',
        'publisher',
        'reason',
        'status',
        'admin_notes',
    ];

    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => 'Tidak diketahui',
        };
    }
}
