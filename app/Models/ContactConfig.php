<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactConfig extends Model
{
    protected $table = 'contact_config';
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'mail_actif'      => 'boolean',
            'whatsapp_actif'  => 'boolean',
        ];
    }

    public static function pourService(string $slug): self
    {
        return static::firstOrCreate(
            ['service_slug' => $slug],
            ['mail_actif' => true, 'whatsapp_actif' => false]
        );
    }
}
