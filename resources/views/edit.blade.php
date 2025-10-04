@extends('components.master')
@section('content')
               
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="title d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Edit Product</h4>
                        <a href="/product" class="btn btn-outline-danger flex items-center">Back</a>
                    </div>
                    <form  class="forms-sample" method="POST" enctype="multipart/form-data">
                      <div class="form-group">
                        <label for="name">Product Name</label>
                        <input name="name" type="text" class="form-control" id="name" placeholder="Name">
                      </div>
                      <div class="form-group">
                        <label for="price">Product Price</label>
                        <input name="price" type="price" class="form-control" id="price" placeholder="Price">
                      </div>
                      <div class="form-group">
                        <label for="qty">Product Qty</label>
                        <input type="number" class="form-control" id="qty" placeholder="Product Qty">
                      </div>
                      <div class="form-group">
                        <label>Product Image</label>
                        <input type="file" name="img[]" class="file-upload-default">
                        <div class="input-group col-xs-12">
                          <input type="text" class="form-control file-upload-info" disabled placeholder="Upload Image">
                          <span class="input-group-append">
                            <button class="file-upload-browse btn btn-info" type="button">Upload</button>
                          </span>
                        </div>
                      </div>

                      <div class="form-group">
                        <label for="desc">Description</label>
                        <textarea class="form-control" id="desc" rows="2"></textarea>
                      </div>
                      <button type="submit" class="btn btn-success mr-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
@endsection