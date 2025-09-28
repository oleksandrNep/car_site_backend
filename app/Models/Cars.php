<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cars extends Model
{
    use HasFactory;

    protected $fillable = ['brand', 'model', 'year', 'price', 'description'];
    
    protected $casts = [
        'price' => 'decimal:2',
        'year' => 'integer'
    ];
    
    // один до одного з головною фоткою
    public function photos(): HasOne
    {
        return $this->hasOne(CarPhotos::class, 'car_id');
    }

    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'options'); 
    }
}