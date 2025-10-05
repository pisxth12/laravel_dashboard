@extends('components.master')
@section('content')
               
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="title d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Edit Product</h4>
                        <a href="/product" class="btn btn-outline-danger flex items-center">Back</a>
                    </div>
                    <form action="{{ route('product.update',$product->id) }}" class="forms-sample" method="POST" enctype="multipart/form-data">
                      @csrf
                      <div class="form-group">
                        <label for="name">Product Name</label>
                        <input name="name" value="{{ ($product->name) }}" type="text" class="form-control @error('name') is-invalid
                        @enderror" id="name" placeholder="Name">
                        @error('name')
                         <p class="text-danger">{{ $message }}</p>
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="price">Product Price</label>
                        <input name="price" value="{{ ($product->price) }}" type="price" class="form-control @error('price') is-invalid
                        @enderror" id="price" placeholder="Price">
                         @error('price')
                         <p class="text-danger">{{ $message }}</p>
                        @enderror
                      </div>
                      <div class="form-group">
                        <label for="qty">Product Qty</label>
                        <input type="number" name="qty"  value="{{ ($product->qty) }}" class="form-control @error('qty') is-invalid
                        @enderror" id="qty" placeholder="Product Qty">
                         @error('qty')
                         <p class="text-danger">{{ $message }}</p>
                        @enderror
                      </div>
                      <div class="form-group">
                        <label>Product Image</label>
                        <input type="hidden" name="old_image" value="{{ $product->image }}">
                        <input type="file"  id="image" name="image" class="form-control">
                      </div>

                      @if ($product->image !=null)
                        <div>
                          <img src="{{ asset('uploads/'.$product->image) }}" alt="" width="30">
                        </div>
                      @endif
                      <div class="form-group">
                        <label for="desc">Description</label>
                        <textarea class="form-control" name="desc" id="desc" rows="2">{{ $product->desc }}</textarea>
                      </div>
                      <button type="submit" class="btn btn-success mr-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
@endsection