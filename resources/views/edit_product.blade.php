@extends('layouts')

@section('title', 'Edit Product | TechPartsHub')

@section('content')
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Edit Product</h1>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('product.update', $product->product_id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label">Product ID</label>
                            <input 
                                type="text" 
                                class="form-control bg-light" 
                                value="{{ $product->product_id }}"
                                readonly
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                name="name" 
                                value="{{ old('name', $product->name) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Product Category</label>
                            <select class="form-select" name="cat" required>
                                <option value="">Select a Category</option>
                                @foreach (['Processor','Motherboard','RAM','Storage','GPU','Power Supply','Peripherals'] as $category)
                                    <option value="{{ $category }}" {{ $product->cat=== $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Quantity</label>
                            <input 
                                type="number" 
                                class="form-control" 
                                name="qty" 
                                min="0" 
                                value="{{ old('qty', $product->qty) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price (₱)</label>
                            <input 
                                type="number" 
                                step="0.01" 
                                class="form-control" 
                                name="price" 
                                value="{{ old('price', $product->price) }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Current Picture</label>
                            @if($product->picture_id && file_exists(public_path('storage/' .$product->picture_id)))
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $product->picture_id) }}" 
                                         alt="{{ $product->name }}" 
                                         width="100"
                                         class="img-thumbnail mb-2">
                            @else
                                <img src="https:via.placeholder.com/100?text=No+Image" 
                                class="img-thumbnail mb-2"
                                alt="No Image">
                                </div>
                            @endif
                            <input 
                                type="file" 
                                class="form-control" 
                                name="picture_id" 
                                accept="image/*"
                            >
                            <small class="text-muted">Leave empty to keep current picture</small>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('product.list') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-warning">
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection