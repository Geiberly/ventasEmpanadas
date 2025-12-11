<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'document_type',
        'document_number',
        'phone',
        'address',
        'email',
    ];

    protected $casts = [
        'name' => 'string',
        'document_type' => 'string',
        'document_number' => 'string',
        'phone' => 'string',
        'address' => 'string',
        'email' => 'string',
    ];

    public function scopeDocument($query, ?string $type, ?string $number)
    {
        if (!$type || !$number) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('document_type', strtoupper($type))
            ->where('document_number', $number);
    }

    public function getDocumentAttribute(): ?string
    {
        if (!$this->document_type || !$this->document_number) {
            return null;
        }

        return strtoupper($this->document_type) . '-' . $this->document_number;
    }
}
