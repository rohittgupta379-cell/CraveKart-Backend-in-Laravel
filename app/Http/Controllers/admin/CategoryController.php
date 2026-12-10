<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
class CategoryController extends Controller
{
    public function index(){
      $categories = Category::orderBy('created_at','DESC')->get();
       // Success Response
            return response()->json([
                'status' => true,
                'message' => 'Categoty fetched successful',
                'data' => [
                    'categories' =>$categories
                ]
            ], 200);
        
    }


     public function store(Request $request){
         $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|unique:categories,name',
        ]);
        
        // Validation Check
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Please fix the validation errors',
                'data' => [
                    'errors' => $validator->errors()
                ]
            ], 422);
        }
        
        $category = new Category();
        $category->name = $request->name;
        $category->status = 'active';
        $category->save();
        
        // Success Response
            return response()->json([
                'status' => true,
                'message' => 'Categoty added successful',
                'data' => [
                    'category' =>$category
                ]
            ], 200);
        
        
    }


     public function show($id){
        $category = Category::find($id);
        if($category == null){
            
            return response()->json([
                'status' => false,
                'message' => 'Categoty not found',
                'data' => []
            ], 404);
        }

        // Success Response
            return response()->json([
                'status' => true,
                'message' => 'Categoty found successful',
                'data' => [
                    'category' =>$category
                ]
            ], 200);
        
    }


     public function update(Request $request, $id){
         $category = Category::find($id);
        if($category == null){
            
            return response()->json([
                'status' => false,
                'message' => 'Categoty not found',
                'data' => []
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:3|',
        ]);
        
        // Validation Check
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Please fix the validation errors',
                'data' => [
                    'errors' => $validator->errors()
                ]
            ], 422);
        }
        
        
        $category->name = $request->name;
        $category->status = 'active';
        $category->save();
        
        // Success Response
            return response()->json([
                'status' => true,
                'message' => 'Categoty update successful',
                'data' => [
                    'category' =>$category
                ]
            ], 200);
        
        
    }


     public function destroy($id){
         $category = Category::find($id);
        if($category == null){
            
            return response()->json([
                'status' => false,
                'message' => 'Categoty not found',
                'data' => []
            ], 404);
        }

        $category->delete();
         return response()->json([
                'status' => true,
                'message' => 'Categoty delete successful',
                'data' => []
            ], 200);
        
        
    }

    
}