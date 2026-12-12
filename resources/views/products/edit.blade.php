@extends('layouts.app')
@section('content')
<h4>Edit product</h4>
<form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('products._form')
</form>
@endsection