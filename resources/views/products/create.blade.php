@extends('layouts.app')
@section('content')
<h4>Add product</h4>
<form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @include('products._form')
</form>
@endsection