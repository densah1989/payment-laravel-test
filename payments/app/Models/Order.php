<?php

namespace App\Models;

use App\Models\Enums\OrderStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property OrderStatus $status
 * @property int $total_amount
 * @property string $currency
 * @property string $notes
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @mixin Builder //It resolves problem of non-indicating QB methods, such as where(), join() etc.
 * @link https://stackoverflow.com/a/48298989
 */
#[Fillable(['user_id', 'status', 'total_amount', 'currency', 'notes'])]
class Order extends Model
{
    //
}
