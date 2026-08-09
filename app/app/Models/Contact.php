<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'phone', 'email', 'message', 'product_id', 'is_read'];

    protected $casts = ['is_read' => 'boolean', 'created_at' => 'datetime'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
