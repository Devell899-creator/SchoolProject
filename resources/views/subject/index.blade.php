<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subject Management</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    max-width:1200px;
    margin:auto;
}

.row{
    display:flex;
    gap:20px;
}

.left{
    width:35%;
}

.right{
    width:65%;
}

.card{
    background:#fff;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,.1);
    overflow:hidden;
}

.card-header{
    background:#007bff;
    color:#fff;
    padding:15px;
    font-size:20px;
    font-weight:bold;
}

.card-body{
    padding:20px;
}

label{
    display:block;
    margin-bottom:6px;
    font-weight:bold;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

button{
    width:100%;
    padding:12px;
    background:#007bff;
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#0056b3;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#007bff;
    color:#fff;
    padding:10px;
}

table td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

tr:nth-child(even){
    background:#f9f9f9;
}

.btn-warning{
    background:#ffc107;
    color:#000;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
}

.btn-danger{
    background:#dc3545;
    color:#fff;
    padding:6px 12px;
    border-radius:4px;
    text-decoration:none;
}

.alert-success{
    background:#d4edda;
    color:#155724;
    padding:12px;
    border-radius:5px;
    margin-bottom:15px;
}

.alert-danger{
    background:#f8d7da;
    color:#721c24;
    padding:12px;
    border-radius:5px;
    margin-bottom:15px;
}

</style>

</head>

<body>

<div class="container">

@if(session('success'))
<div class="alert-success">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert-danger">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">

<div class="left">

<div class="card">

<div class="card-header">
Add Subject
</div>

<div class="card-body">

<form action="{{ url('/subject/store') }}" method="POST">

@csrf

<label>Subject Name</label>
<input type="text" name="name" value="{{ old('name') }}" placeholder="Enter Subject Name">

<label>Subject Code</label>
<input type="text" name="code" value="{{ old('code') }}" placeholder="Enter Subject Code">

<label>Credit Hours</label>
<input type="number" name="credit_hours" value="{{ old('credit_hours') }}" placeholder="Enter Credit Hours">

<button type="submit">
Save Subject
</button>

</form>

</div>

</div>

</div>

<div class="right">

<div class="card">

<div class="card-header">
Subject List
</div>

<div class="card-body">

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Code</th>
<th>Credit Hours</th>
<th>Action</th>
</tr>

@forelse($subjects as $subject)

<tr>

<td>{{ $subject->id }}</td>
<td>{{ $subject->name }}</td>
<td>{{ $subject->code }}</td>
<td>{{ $subject->credit_hours }}</td>

<td>

<a class="btn-warning" href="{{ url('/subject/edit/'.$subject->id) }}">
Edit
</a>

<a class="btn-danger"
href="{{ url('/subject/delete/'.$subject->id) }}"
onclick="return confirm('Are you sure?')">
Delete
</a>

</td>

</tr>

@empty

<tr>
<td colspan="5">No Subject Found</td>
</tr>

@endforelse

</table>

</div>

</div>

</div>

</div>

</div>

</body>
</html>
```
