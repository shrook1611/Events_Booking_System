<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;

class CategoryController extends Controller
{
  public function index(){
   return CategoryResource::collection(Category::all());
  }


public function show(Category $category){
    return new CategoryResource($category);

}


public function store(CategoryRequest $request){
$data=$request->validated();
$category=Category::create($data);
return new CategoryResource($category);


}

public function update(CategoryRequest $request, Category $category){

$data=$request->validated();
  $category->update($data);
return new CategoryResource($category);


}
public function destroy(Category $category){
$category->delete();
return response()->json(['message'=>'Category deleted successfully','status'=> 200]);

}

public function toggle(Category $category){

$category->isActive=!$category->isActive;
$category->save();

return new CategoryResource($category);
}
}
