<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Product;
use Illuminate\Support\Facades\File;
class ProductController extends Controller
{
    public function index(){
        $products = Product::orderBy('created_at','DESC')->get();
        //    Success Response
            return response()->json([
                'status' => true,
                'message' => 'Product fetched successful',
                'data' => [
                    'products' =>$products
                ]
            ], 200);
        
    }

    public function store(Request $request){
       $validator = Validator::make($request->all(), [
       'name'        => 'required|string|min:3|max:255',
       'category_id' => 'required|exists:categories,id',
       'price'       => 'required|numeric|min:0',
       'qty'         => 'required|integer|min:0',
       'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
       'status'      => 'required|in:active,block',
       'is_featured' => 'required|in:yes,no',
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

        $product = new Product();
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->qty = $request->ame;
        $product->qty = $request->qty;
        $product->summary = $request->summary;
        $product->status = $request->status;
        $product->is_featured = $request->is_featured;
        $product->save();

        // Upload Image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $product->image = $imageName;
            $product->save();
        }

        // Success Response
            return response()->json([
                'status' => true,
                'message' => 'Dish added successful',
                'data' => [
                    'product' =>$product
                ]
            ], 200);

        
        
    }

    public function show($id){
         $product = Product::find($id);
        if($product == null){
            
            return response()->json([
                'status' => false,
                'message' => 'Product not found',
                'data' => []
            ], 404);
        }

        // Success Response
            return response()->json([
                'status' => true,
                'message' => 'Product found successful',
                'data' => [
                    'product' =>$product
                ]
            ], 200);
        
    }

   public function update(Request $request, $id)
    {
        $product = Product::find($id);
        if ($product == null) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found',
                'data' => []
            ], 404);
        }
        // Validation
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|min:3|max:255',
            'category_id' => 'required|exists:categories,id',
            'summary'     => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'qty'         => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'      => 'required|in:active,block',
            'is_featured' => 'required|in:yes,no',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Please fix the validation errors',
                'data' => [
                    'errors' => $validator->errors()
                ]
            ], 422);
        }
        // Update Product Details
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->summary = $request->summary;
        $product->price = $request->price;
        $product->qty = $request->qty;
        $product->status = $request->status;
        $product->is_featured = $request->is_featured;

        // Upload New Image
        if ($request->hasFile('image')) {
            // Delete Old Image
            if (
                $product->image &&
                File::exists(public_path('uploads/products/' . $product->image))
            ) {
                File::delete(public_path('uploads/products/' . $product->image));
            }

            // Save New Image
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $product->image = $imageName;
        }

        // Save Product
        $product->save();

        return response()->json([
            'status' => true,
            'message' => 'Dish updated successfully',
            'data' => [
                'product' => $product
            ]
        ], 200);
    }

    public function destroy($id){
         $product = Product::find($id);
        if($product == null){
            
            return response()->json([
                'status' => false,
                'message' => 'Dish not found',
                'data' => []
            ], 404);
        }

        $product->delete();
         return response()->json([
                'status' => true,
                'message' => 'Dish delete successful',
                'data' => []
            ], 200);
        
        
    }
    
}