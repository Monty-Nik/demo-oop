<?php
namespace Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = ['building_id', 'image_path', 'is_main'];

    public function building()
    {
        return $this->belongsTo(Building::class);
    }
    public function images()
    {
        return $this->hasMany(BuildingImage::class);
    }

    public function mainImage()
    {
        return $this->hasOne(BuildingImage::class)->where('is_main', 1);
    }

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