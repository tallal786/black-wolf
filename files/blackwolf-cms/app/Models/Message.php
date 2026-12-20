<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['name', 'email', 'subject', 'message', 'ip', 'mail_sent', 'read_at'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime', 'mail_sent' => 'boolean'];
    }
}
