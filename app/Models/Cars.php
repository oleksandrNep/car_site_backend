<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cars extends Model
{
    use HasFactory;

    protected $fillable = ['brand', 'model', 'year', 'price', 'description'];
    
    protected $casts = [
        'price' => 'decimal:2',
        'year' => 'integer'
    ];
    
    // Зв'язок "один до одного" з фото
    public function photos(): HasOne
    {
        return $this->hasOne(CarPhotos::class, 'car_id'); // Вказуємо foreign key
    }
}