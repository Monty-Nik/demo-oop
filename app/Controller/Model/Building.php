<?php
namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = ['name', 'address'];

    public function premises()
    {
        return $this->hasMany(Premise::class);
    }

    // Общая площадь всех помещений в здании
    public function getTotalAreaAttribute()
    {
        return $this->premises()->sum('area');
    }

    // Общее количество посадочных мест в здании
    public function getTotalSeatsAttribute()
    {
        return $this->premises()->sum('seats');
    }
}