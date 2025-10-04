<?php

namespace App\Http\Controllers;

use App\Models\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index(){
        $products = Product::orderBy("id","ASC")->paginate(10);
        return view('product',[
            'product_key'=>$products
        ]);
    }
    public function create(){
        return view('create');
    }

    public function edit(){
        return view('edit');
    }

    public function store(Request  $request){


        $validator = Validator::make($request->all(),[
            "name"=>'required|min:5',
            'price'=>'required',
            'qty'=>'required'
        ]);
        if($validator->passes()){
            $product = new Product();
            $product->name = $request->input('name');
            $product->price = $request->input('price');
            $product->qty = $request->input('qty');
            $product->desc = $request->desc;
            
            $imagePath = public_path('uploads/');
            

            if($request->hasFile('image') && $request->file('image')->isValid()){
                $file = $request->file('image');
                $uploadPath = public_path('uploads');
                if(!File::exists($uploadPath)){
                    File::makeDirectory($imagePath,0775,true);
                }
                $imageName = rand(0,99999999).time().".". $file->getClientOriginalExtension();
                $file->move($imagePath, $imageName);
                $product->image = $imageName;
            }

            Session::flash('success','Product add successfully');

            $product->save();

            return response()->json([
                "status"=>201,
                "message"=>"Create product successfully"
            ],201);
        }else{
            return response()->json([
                "status"=>500,
                "message"=>"Please config error",
                "errors"=> $validator->errors()
            ]);
        }


    }

    public function delete(string $id){
     $product = Product::find($id);
     if(!$product){
        return redirect()->back();
     }

     if($product->image != null){
        $image_path = public_path('uploads/'.$product->image);
        if(File::exists($image_path)){
            File::delete($image_path);
        }
     }
     $product->delete();

     return redirect()->back()->with('success','Product delete success');
    
    }
}


