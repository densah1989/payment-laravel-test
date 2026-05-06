<?php

namespace App\Models;

use App\Models\Enums\PaymentStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $order_id
 * @property PaymentStatus $status
 * @property int $amount
 * @property string $currency
 * @property string $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @mixin Builder //It resolves problem of non-indicating QB methods, such as where(), join() etc.
 * @link https://stackoverflow.com/a/48298989
 */
#[Fillable(['user_id', 'order_id', 'status', 'amount', 'currency', 'notes'])]
class Payment extends Model
{
    //
}
