@extends('components.master')
@section('content')
               
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">

                    <div class="title d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Create Product</h4>
                        <a href="/product" class="btn btn-outline-danger flex items-center">Back</a>
                    </div>


                    <form class="forms-sample" method="POST" id="formCreateProduct" enctype="multipart/form-data">
                      @csrf
                      <div class="form-group">
                        <label for="name">Product Name</label>
                        <input name="name" type="text" class="form-control" id="name" placeholder="Name">
                        
                        <p></p>

                      </div>
                      <div class="form-group">
                        <label for="price">Product Price</label>
                        <input name="price" type="number" class="form-control" id="price" placeholder="Price">
                        
                        <p></p>

                      </div>
                      <div class="form-group">
                        <label for="qty">Product Qty</label>
                        <input type="number" name="qty" class="form-control" id="qty" placeholder="Product Qty">
                        
                        <p id="p"></p>

                      </div>
                      <div class="form-group">
                        <label>Product Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                
                        <p></p>
                      </div>
                      <div class="form-group">
                        <label for="desc">Description</label>
                        <textarea name="desc" class="form-control" id="desc" rows="2"></textarea>
                      </div>
                      <button  type="submit" class="btn btn-success mr-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>

                  </div>
                </div>
              </div>
@endsection
  @section('scripts')
  <script>
    $('form').on('submit' , function(e){
      e.preventDefault();
      let payloads = new FormData(this);
      $.ajax({
        type: "POST",
        url: "{{ route('product.store') }}",
        data: payloads,
        dataType: "json",
        contentType:false,
        processData:false,
        success: function (response) {
          if(response.status === 201){
             alert("Add success");
             $('form').trigger('reset');
             window.location.href = "{{ route('product.list') }}"
            
          }else{
            let erorrs = response.errors;
            if(erorrs.name != null){
              $('#name').addClass('is-invalid').siblings('p').addClass('text-danger').text(erorrs.name)
            }else{
              $('#name').removeClass('is-invalid').siblings('p').removeClass('text-danger').text("")
            }
            if(erorrs.price !=null){
              $('#price').addClass('is-invalid').siblings('p').addClass('text-danger').text(erorrs.price);
            }else{
              $('#price').removeClass('is-invalid').siblings('p').removeClass('text-danger').text('');
            }
            if(erorrs.qty != null){
              $("#qty").addClass('is-invalid').siblings('p').addClass('text-danger').text(erorrs.qty);
            }else{
              $('#qty').removeClass('is-invalid').siblings('p').removeClass("text-danger").text("");
            }
          }
        },
        error:function(xhr){
            console.log(xhr);
            
        }
      });
    })
  </script>

  @endsection