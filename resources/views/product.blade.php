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
                          <a href="{{ route('product.create') }}"  class="btn btn-primary flex items-center">Add Product</a>
                        </div>
                    <form action="" class="my-3 d-flex justify-content-between align-items-center">
                      <input class="form-control" value="{{ Request::get('search') }}" name="search" type="search" placeholder="Search...">
                       <a href="{{ route('product.list') }}" class="px-2"><i class="bi bi-arrow-clockwise"></i> refresh</a>
                       
                    </form>
                        <div class="table-responsive">
                          <table class="table table-striped table-hover">
                            <thead class="">
                              <tr>
                                <th>Product ID</th>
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
                                    <td>
                                      <input onchange="handleSelelect()" type="checkbox" value="{{ $products->id }}" >
                                      P00{{ $products->id }}
                                    </td>
                                    <td>{{strlen( $products->name)>10 ? substr($products->name,0,10).'...': $products->name }}</td>
                                    <td>{{ number_format($products->price,2) }}</td>

                                    <td>{{ $products->qty}}</td>
                                    <td>
                                      <img src="{{ asset('uploads/'.$products->image) }}" alt="">
                                    </td>
                                    <td>
                                        <a class="btn btn-outline-warning" href="{{ route('product.edit',$products->id)}}">Edit</a>
                                        <a 
                                        onclick="return confirm('do you wwant to delte')"
                                        class="btn btn-outline-danger  btn-delete" href="{{ route('product.delete', $products->id) }}">Delete</a>
                                    </td>
                                </tr>
                              @endforeach
                              
                            </tbody>
                          </table>

                          <div class="mt-3 d-flex justify-content-between" >
                           <div>
                            {{ $product_key->links() }}
                            
                           </div>
                           <div class="delete-multiple d-flex justify-content-end">
                                <button product-ids="" onclick="selectDelete()" id="btn-delete-selete" class="btn btn-danger btn-delete d-none">Delete</button>
                           </div>
                          </div>

                        </div>
                      </div>
                    </div>
                  </div>
@endsection

@section('scripts')
    <script>
      const handleSelelect=()=>{
        let selectedProduct = []
        $('input[type="checkbox"]:checked').each(function(){
          selectedProduct.push($(this).val());
        })

        if(selectedProduct.length>=1){
          $('#btn-delete-selete').removeClass('d-none');

          let productID = selectedProduct.join(',',);
          $("#btn-delete-selete").attr('product-ids',productID);
        }else{
          $('#btn-delete-selete').addClass('d-none')
        }
      }

      const selectDelete =()=>{
        
        if(confirm('Do you want to delete this product ?')){
          let product_ids = $("#btn-delete-selete").attr('product-ids');
          console.log("product_ids =", product_ids);

          $.ajax({
            type: "POST",
            url: "{{ route('product.selectDelete') }}",
            data: {
              idAll:product_ids
            },
            dataType: "json",
            success: function (response) {
              if(response.status ===200){
              window.location.href="{{ route('product.list') }}"
              }
              
            }
          });
        }
      }

    </script>
@endsection