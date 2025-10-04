<?php

namespace App\Models\Message;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
  protected $fillable = [
    'name',
    'email',
    'phone',
    'message',
    'is_read',
    'remark'
  ];
}
