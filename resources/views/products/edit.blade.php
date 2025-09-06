<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel 12 CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>


    <div class="bg-dark text-center text-white py-3 ">
        <h2>Laravel 12 CRUD</h2>
    </div>
    <div class="container mb-5">
        <div class="row">
            <div class="d-flex justify-content-end p-0 mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-dark">Back</a>
            </div>
            <div class="card p-0 mt-3">
                <div class=" card-header bg-dark text-white">
                    <h3>Edit Products</h3>
                </div>
                <div class="card-body shadow-lg">
                    <form action="{{ route('products.update', $product->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input value="{{ old('name', $product->name) }}" type="text"
                                class="form-control @error('name') is-invalid
                                
                    @enderror"
                                id="name" name="name" placeholder="name">
                            @error('name')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror


                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file"
                                class="form-control @error('image') is-invalid
                                
                    @enderror"
                                id="image" name="image">
                            @error('image')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror

                            @if (!empty($product->image))
                                <img class="rounded mt-3" src="{{ asset('uploads/products/' . $product->image) }}"
                                    width="150">
                            @endif



                        </div>
                        <div class="mb-3">
                            <label for="sku" class="form-label">Sku</label>
                            <input value="{{ old('sku', $product->sku) }}" type="text"
                                class="form-control @error('sku') is-invalid
                                
                            @enderror"
                                id="sku" name="sku" placeholder="sku">
                            @error('sku')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror

                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price</label>
                            <input type="text" value="{{ old('price', $product->price) }}"
                                class="form-control @error('price') is-invalid
                                
                            @enderror"
                                id="price" name="price" placeholder="price">
                            @error('price')
                                <p class="invalid-feedback">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option {{ $product->status == 'Active' ? 'seclect' : '' }} value="Active">Active
                                </option>
                                <option {{ $product->status == 'Inactive' ? 'seclect' : '' }} value="Inactive">
                                    Inactive</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>


                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>
</body>

</html>
