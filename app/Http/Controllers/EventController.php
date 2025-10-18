<?php

namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Requests\EventRequest;
use App\Http\Resources\EventResource;
use Carbon\Carbon;

class EventController extends Controller
{
     public function index(){
   return EventResource::collection(Event::with('category')->get());
  }


public function show(Event $event){
    return new EventResource($event);

}


public function store(EventRequest $request){
$data=$request->validated();
$data['date'] = Carbon::createFromFormat('d/m/Y', $data['date'])->format('Y-m-d');
$event=Event::create($data);
return new EventResource($event);


}

public function update(EventRequest $request, Event $event){

$data=$request->validated();
$data['date'] = Carbon::createFromFormat('d/m/Y', $data['date'])->format('Y-m-d');
  $event->update($data);
return new EventResource($event);


}
public function destroy(Event $event){
$event->delete();
return response()->json(['message'=>'Event deleted successfully','status'=> 200]);

}

public function toggle(Event $event){

$event->isActive=!$event->isActive;
$event->save();

return new EventResource($event);
}
}
