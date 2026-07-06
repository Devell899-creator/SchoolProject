@extends('backend.layouts.app')
@section('section')

<style>

.card{
    border:none;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.card-header{
    background:#007bff;
    color:#fff;
    font-size:20px;
    font-weight:bold;
    padding:15px 20px;
}

.form-control{
    border-radius:5px;
}

.btn-update{
    background:#007bff;
    color:#fff;
    border:none;
    padding:10px 20px;
    border-radius:5px;
    font-weight:bold;
}

.btn-update:hover{
    background:#0056b3;
    color:#fff;
}

.btn-back{
    background:#6c757d;
    color:#fff;
    padding:10px 20px;
    border-radius:5px;
    text-decoration:none;
    margin-left:10px;
}

.btn-back:hover{
    background:#545b62;
    color:#fff;
    text-decoration:none;
}

.alert-danger{
    border-radius:5px;
}

</style>

<div class="container-fluid">

<div class="row justify-content-center">

<div class="col-md-8">

<div class="card">

<div class="card-header">

<i class="fas fa-edit"></i>

Edit Classroom

</div>

<div class="card-body">

@if($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form action="{{ route('classroom.update',$classroom->id) }}" method="POST">

@csrf
@method('PUT')

<div class="form-group">

<label>Class Name</label>

<input
type="text"
name="name"
class="form-control"
value="{{ old('name',$classroom->name) }}"
placeholder="Enter Class Name">

</div>

<div class="form-group">

<label>Section</label>

<input
type="text"
name="section"
class="form-control"
value="{{ old('section',$classroom->section) }}"
placeholder="Enter Section">

</div>

<div class="mt-4">

<button type="submit" class="btn btn-update">

<i class="fas fa-save"></i>

Update Classroom

</button>

<a href="{{ route('classroom.index') }}" class="btn-back">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

@endsection