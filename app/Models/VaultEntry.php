<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class VaultEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_name',
        'username',
        'url',
        'encrypted_password',
        'notes',
    ];

    // Relacion con usuario
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor para password - desencripta automáticamente
     * Mutator para password - encripta automáticamente
     */
    protected function password(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->encrypted_password ? Crypt::decryptString($this->encrypted_password) : null,
            set: fn($value) => ['encrypted_password' => $value ? Crypt::encryptString($value) : null],
        );
    }
}
