<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseRecord extends Model
{
    protected $table = 'purchase_records';
    protected $fillable = ['user_id', 'combined_order_id', 'payment_type'];

    public function combinedOrder()
    {
        return $this->belongsTo(CombinedOrder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
