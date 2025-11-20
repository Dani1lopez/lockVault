<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaultEntry extends Model
{
    use HasFactory;
    
    protected $fillable = ['user_name','service_name','encrypted_password'];

    //Relacion con usuario
    public function user(): BelongsTo{
        return $this->belongsTo(User::class);
    }
}
