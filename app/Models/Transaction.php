<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_amount',
        'customer_name',
        'customer_email',
        'customer_phone',
        'status'
    ];

    // Generate unique transaction ID
    public static function generateTransactionId()
    {
        $latest = self::orderBy('created_at', 'desc')->first();
        if (!$latest) {
            return 'TRX001';
        }
        $number = intval(substr($latest->transaction_id, 3));
        $nextNumber = $number + 1;
        return 'TRX' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }

    // Relationship with Product
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
    //
}
