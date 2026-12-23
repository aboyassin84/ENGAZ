<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class NoteTransfer extends Model
{
    protected $fillable = [
        'user_id',
        'from_note_id',
        'to_note_id',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function fromNote()
    {
        return $this->belongsTo(Note::class, 'from_note_id');
    }

    public function toNote()
    {
        return $this->belongsTo(Note::class, 'to_note_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function tableReady(): bool
    {
        static $ready = null;

        if ($ready === null) {
            $ready = Schema::hasTable('note_transfers');
        }

        return $ready;
    }
}
