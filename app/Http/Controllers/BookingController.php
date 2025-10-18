<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;

class BookingController extends Controller
{
      public function index(){
   return BookingResource::collection(Booking::with('event')->get());
  }


public function show(Booking $booking){
    return new BookingResource($booking);

}


public function store(BookingRequest $request){
$data=$request->validated();
$booking=Booking::create($data);
return new BookingResource($booking);


}

public function update(BookingRequest $request, Booking $booking){

$data=$request->validated();

  $booking->update($data);
return new BookingResource($booking);


}
public function destroy(Booking $booking){
$booking->delete();
return response()->json(['message'=>'Booking deleted successfully','status'=> 200]);

}

public function toggle(Booking $booking){

$booking->isActive=!$booking->isActive;
$booking->save();

return new BookingResource($booking);
}
}
