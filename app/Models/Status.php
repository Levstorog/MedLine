<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title'])]
class Status extends Model
{
    public const NEW = 'Новая';
 
    public const TITLES = ['Новая', 'Подтверждена', 'Приём состоялся', 'Отменена'];
 
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
