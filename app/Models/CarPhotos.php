<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarPhotos extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'photo1',
        'photo2',
        'photo3',
        'photo4',
        'photo5', 
        'photo6',
        'photo7',
        'photo8',
    ];
    
    // Зв'язок "багато до одного" з авто
    public function car(): BelongsTo
    {
        return $this->belongsTo(Cars::class, 'car_id'); // Вказуємо foreign key
    }
}