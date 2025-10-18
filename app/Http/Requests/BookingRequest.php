<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if($this->user()->role==='admin'){
            return true;
        }
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
          $isCreate=route('events.store');
        return [
           "user_id"=>[$isCreate?"required":"nullable",'exists:users,id'],
           'event_id'=>[$isCreate?"required":"nullable",'exists:events,id'],
           "status"=>[$isCreate?"required":"nullable",'in:pending,cancelled,confirmed'],


        ];
    }

public function messages(): array{


    return [

'user_id.required'=>'User ID is required',
'event_id.required'=>'Event ID is required',
'status.required'=>'Status is required',


    ] ;
}







}
