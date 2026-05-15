<?php

declare(strict_types = 1);

namespace App\Models;

use App\Enums\PaymentStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $order_id
 * @property ?string $external_id
 * @property PaymentStatus $status
 * @property int $amount
 * @property string $currency
 * @property string $notes
 * @property ?string $payment_url
 * @property string $provider
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @mixin Builder //It resolves problem of non-indicating QB methods, such as where(), join() etc.
 * @link https://stackoverflow.com/a/48298989
 */
#[Fillable(['user_id', 'order_id', 'status', 'amount', 'currency', 'notes', 'payment_url', 'provider', 'external_id'])]
class Payment extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $casts = [
        'status' => PaymentStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
