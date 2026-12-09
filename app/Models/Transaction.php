<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'account_id',
        'transaction_date',
        'shipping_address',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    protected function casts(): array
    {
        return ['transaction_date' => 'date'];
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function getTotalAttribute(): int
    {
        return $this->details->sum(fn ($detail) => $detail->price * $detail->quantity);
    }
}
