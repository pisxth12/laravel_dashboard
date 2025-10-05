@extends('components.master')
@section('content')

<div class="container my-5">
    <div class="row g-4">
        @foreach ($product_key as $product)
        <div class="col-sm-6 col-md-4 col-lg-3 d-flex justify-content-center">
            <div class="card shadow-sm rounded-4 border-0" style="width: 18rem;">
                <img class="card-img-top rounded-top-4" 
                     src="{{ asset('uploads/'.$product->image) }}" 
                     alt="{{ $product->name }}" 
                     style="height: 200px; object-fit: contain;">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                    <p class="card-text text-muted small">{{ $product->desc }}</p>
                    <a href="#" class="btn btn-primary px-4 rounded-pill">View More</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection
