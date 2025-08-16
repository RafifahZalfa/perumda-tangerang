<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = ['transaction_id', 'status','cancel_reason', 'note',   'resi',];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
