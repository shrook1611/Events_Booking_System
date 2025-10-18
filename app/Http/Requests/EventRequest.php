<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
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
           "title"=>[$isCreate?"required":"nullable",'string','max:100'],
           'description'=>[$isCreate?"required":"nullable",'string'],
              'location'=>[$isCreate?"required":"nullable",'string','max:255'],
              'date'=>[$isCreate?"required":"nullable",'date'],
                'available_seats'=>[$isCreate?"required":"nullable",'integer','min:1'],
                'category_id'=>[$isCreate?"required":"nullable",'exists:categories,id'],


        ];
    }
public function messages(): array{


    return [
'title.required'=>'Category name is required',
'description.required'=>'Description is required',
'location.required'=>'Location is required',
'date.required'=>'Date is required',
'available_seats.required'=>'Available seats is required',



    ] ;
}






}
