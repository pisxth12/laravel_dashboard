<?php

namespace App\Http\Controllers;

use App\Models\Product;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{




    public function showProduct(){
          $products = Product::orderBy("id","ASC")->get();
        return view('showProduct',[
            'product_key'=>$products
        ]);
    }
    public function product(Request $request){

        if($request->get('search')!=''){
            $products = Product::orderBy('id','DESC')->where('name','LIKE','%'. $request->get('search') ."%")->paginate(10);
        }else{
            $products = Product::orderBy('id','ASC')->paginate(8);
        }

        return view('product',[
            'product_key'=>$products
        ]);
    }
    public function create(){
        return view('create');
    }
    public function edit(Request $request,  $id){
        $validator = Validator::make($request->all(),[
        ]);

        $product = Product::find($id);
        if(!$product){
            return redirect()->back();
        }

        return view('edit',[
            'product'=>$product
        ]);
    }
    public function update(Request $request , $id){

        $product= Product::find($id);;
    
        // return $product;
        $validator = Validator::make($request->all(),[
            'name'=>"required|min:5",
            "price"=>"required",
            "qty"=>"required"
        ]);

        if(!$product){
            return redirect()->back()->withErrors("error","id not found");
        }

        if($validator->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }else{
            $product = Product::find($id);
            $product->name = $request->input('name');
            $product->price = $request->input('price');
            $product->qty = $request->input('qty');
            $product->desc = $request->input('desc');

            if($request->hasFile('image')){
                $file = $request->file('image');
                $imageName = rand(0,999999).".". $file->getClientOriginalExtension();
                $file->move(public_path('uploads'),$imageName);

                if($request->old_image != null){
                    $image_path = public_path('uploads/'.$request->old_image);
                    if(File::exists($image_path)){
                        File::delete($image_path);
                    }
                }
            }else{
                $imageName=$request->old_image;
            }

            $product->image = $imageName;


            $product->save();

            Session::flash('success','update successfully');
            return redirect()->route('product.list');
        }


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
            $product->desc = $request->input("desc");
            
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

    public function selectDelete(Request $request){
        $product_IDs = $request->idAll;
        $id_array = explode(',',$product_IDs);
        
        foreach($id_array as $id){
            $product = Product::find($id);
            if(!empty($product->image)){
                $image_path = public_path('uploads/'. $product->image);
                if(File::exists($image_path)){
                    File::delete($image_path);
                }
            }
            $deleteName[] = $product->name;
            $product->delete();
        }


        if(!empty($product->image)){
            Session::flash('success',' delete ( '. implode(' , ',$deleteName) .') success');
        }

        




        return response()->json([
            'status'=>200,
            'message'=>'Product delete successfully'
        ]);
        
    }


}


