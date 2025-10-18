<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
   protected $fillable = [ 'title','category_id','description','date','location' ,'avaliable_seats','isActive'];


Public function category(){

    return $this->belongsTo(Category::class);
}




public function bookings(){

    return $this->hasMany(Booking::class);
}







}
