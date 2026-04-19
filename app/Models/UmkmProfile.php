<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmkmProfile extends Model
{
    // Mencegah Mass Assignment Vulnerability
    protected $fillable = [
        'user_id', 
        'business_name', 
        'whatsapp_number', 
        'address', 
        'logo_path'
    ];

    // Relasi: Satu profil ini milik satu User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}