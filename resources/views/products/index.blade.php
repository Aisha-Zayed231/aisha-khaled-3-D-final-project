@extends('layouts.admin-layout') 
@section('title', 'Products') 
@section('content') 
    <h2>Products</h2> 
    <a href="{{route('products.create')}}" class="btn btn-primary mb-3">Add Product</a> 
    @if(session('success')) 
        <div class="alert alert-success"> 
            {{ session('success') }} 
        </div> 
    @endif 
 
    <table class="table table-bordered"> 
        <thead> 
            <tr> 
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Image</th>
                <th>Actions</th> 
            </tr> 
        </thead> 
        <tbody> 
            @foreach ($products as $product) 
                <tr> 
                    <td>{{ $product->name }}</td> 
                    <td>${{ $product->price }}</td> 
                    <td>{{ $product->category->name }}</td> 
                    <td> 
                        @if($product->image) 
                            <img src="{{ asset('storage/' . $product->image) }}" width="80"> 
                        @endif 
                    </td> 
                    <td> 
                        <a href="{{ route('products.edit', $product) }}" class="btn btn-warning btn-sm">Edit</a> 
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline"> 
                            @csrf @method('DELETE') 
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button> 
                        </form> 
                    </td> 
                </tr> 
            @endforeach 
        </tbody>
    </table> 
@endsection