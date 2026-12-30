<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $table = 'contact_messages';
    protected $guarded = ['id'];

    public function reponses()
    {
        return $this->hasMany(ContactReponse::class, 'message_id');
    }
}
