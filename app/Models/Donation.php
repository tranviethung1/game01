<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'uid',
        'payment_gateway',
        'paypal_order_id',
        'paypal_transaction_id',
        'paypal_payer_email',
        'paypal_payer_name',
        'amount',
        'currency',
        'status',
        'message',
        'paypal_response',
        'payoneer_list_id',
        'payoneer_transaction_id',
        'payoneer_payer_email',
        'payoneer_payer_name',
        'payoneer_response',
    ];

    protected $casts = [
        'amount'             => 'decimal:2',
        'paypal_response'    => 'array',
        'payoneer_response'  => 'array',
    ];

    public function gameUser()
    {
        return $this->belongsTo(GameUser::class, 'uid', 'uid');
    }

    public function getFormattedAmountAttribute(): string
    {
        return '$' . number_format($this->amount, 2);
    }

    public function getTransactionIdAttribute(): ?string
    {
        return $this->paypal_transaction_id ?? $this->payoneer_transaction_id;
    }

    public function getPayerEmailAttribute(): ?string
    {
        return $this->paypal_payer_email ?? $this->payoneer_payer_email;
    }

    public function getPayerNameAttribute(): ?string
    {
        return $this->paypal_payer_name ?? $this->payoneer_payer_name;
    }

    public function getGatewayLabelAttribute(): string
    {
        return match ($this->payment_gateway) {
            'payoneer' => 'Payoneer',
            default    => 'PayPal',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'badge-success',
            'pending'   => 'badge-warning',
            'failed'    => 'badge-danger',
            'refunded'  => 'badge-info',
            default     => 'badge-secondary',
        };
    }
}
