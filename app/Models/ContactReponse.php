<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactReponse extends Model
{
    protected $table = 'contact_reponses';
    protected $guarded = ['id'];

    public function message()
    {
        return $this->belongsTo(ContactMessage::class, 'message_id');
    }

    public function envoyePar()
    {
        return $this->belongsTo(User::class, 'envoye_par');
    }
}
