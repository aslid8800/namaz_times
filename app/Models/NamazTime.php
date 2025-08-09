<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NamazTime extends Model
{
    // Если ты не используешь mass assignment — можно оставить пусто

    // Укажем, какие поля можно обновлять через fill()
    protected $fillable = ['name', 'time', 'date'];

    // Если имя таблицы нестандартное — можно указать явно
    // protected $table = 'namaz_times';
}
