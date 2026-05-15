<?php

declare(strict_types = 1);

namespace App\Models;

use App\Enums\Currency;
use App\Enums\OrderStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property OrderStatus $status
 * @property float $total_amount
 * @property Currency $currency
 * @property string $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property Carbon $deleted_at
 * @mixin Builder //It resolves problem of non-indicating QB methods, such as where(), join() etc.
 * @link https://stackoverflow.com/a/48298989
 */
#[Fillable(['user_id', 'status', 'total_amount', 'currency', 'notes'])]
class Order extends Model
{
    use HasFactory;

    public $timestamps = true;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
