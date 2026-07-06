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
    padding:15px 20px;
    font-size:20px;
    font-weight:bold;
}

.add-btn{
    float:right;
    background:#28a745;
    color:#fff;
    padding:10px 18px;
    text-decoration:none;
    border-radius:5px;
    font-weight:600;
    transition:.3s;
}

.add-btn:hover{
    background:#218838;
    color:#fff;
    text-decoration:none;
}

.table{
    margin-top:15px;
}

.table th{
    background:#007bff;
    color:#fff;
    text-align:center;
    vertical-align:middle;
}

.table td{
    text-align:center;
    vertical-align:middle;
}

.btn-edit{
    background:#ffc107;
    color:#000;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
}

.btn-edit:hover{
    background:#e0a800;
    color:#000;
}

.btn-delete{
    background:#dc3545;
    color:#fff;
    border:none;
    padding:6px 12px;
    border-radius:4px;
}

.btn-delete:hover{
    background:#c82333;
}

.alert-success{
    border-radius:5px;
}

</style>

<div class="container-fluid">

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<div class="card">

<div class="card-header">

Classroom Management

<a href="{{ route('classroom.create') }}" class="add-btn">

<i class="fas fa-plus"></i>

Add Classroom

</a>

</div>

<div class="card-body">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>

<th>Class Name</th>

<th>Section</th>

<th width="180">Action</th>

</tr>

</thead>

<tbody>

@forelse($classrooms as $classroom)

<tr>

<td>{{ $classroom->id }}</td>

<td>{{ $classroom->name }}</td>

<td>{{ $classroom->section }}</td>

<td>

<a href="{{ route('classroom.edit',$classroom->id) }}"
class="btn-edit">

<i class="fas fa-edit"></i>

Edit

</a>

<form action="{{ route('classroom.destroy',$classroom->id) }}"
method="POST"
style="display:inline;">

@csrf
@method('DELETE')

<button type="submit"
class="btn-delete"
onclick="return confirm('Delete this classroom?')">

<i class="fas fa-trash"></i>

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="4">

No Classroom Found

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

@endsection