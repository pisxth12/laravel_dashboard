@extends('components.master')
@section('content')
 <div class="col-md-12 grid-margin">
                    <div class="card">
                      <div class="card-body">
                    @if (Session::has('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                          <p>{{ Session::get('success') }}</p>
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>
                    @endif
                        <div class="d-flex justify-content-between">
                          <h4 class="card-title mb-0">All Product</h4>
                                    <a href="/product/create" class="btn btn-primary flex items-center">Add Product</a>
                        </div>
                        <div class="table-responsive">
                          <table class="table table-striped table-hover">
                            <thead class="">
                              <tr>
                                <th>Invoice ID</th>
                                 <th>Name</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Image</th>
                                <th>Action</th>
                              </tr>
                            </thead>
                            <tbody>
                              @foreach ($product_key as $products )
                                <tr>
                                    <td>P00{{ $products->id }}</td>
                                    <td>{{strlen( $products->name)>10 ? substr($products->name,0,10).'...': $products->name }}</td>
                                    <td>{{ number_format($products->price,2) }}</td>

                                    <td>{{ $products->qty}}</td>
                                    <td>
                                      <img src="{{ asset('uploads/'.$products->image) }}" alt="">
                                    </td>
                                    <td>
                                        <a class="btn btn-outline-warning" href="/product/edit">Edit</a>
                                        <a 
                                        onclick="return  confirm('do you want to delete product?')"
                                        class="btn btn-outline-danger" href="{{ route('product.delete', $products->id) }}">Delete</a>
                                    </td>
                                </tr>
                              @endforeach
                              
                            </tbody>
                          </table>

                          <div class="mt-3">
                           {{ $product_key->links() }}
                          </div>

                        </div>
                      </div>
                    </div>
                  </div>
@endsection

