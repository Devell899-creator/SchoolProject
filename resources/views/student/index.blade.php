<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Directory</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    max-width:1400px;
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
    box-shadow:0 3px 10px rgba(0,0,0,.1);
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
    margin-bottom:5px;
    font-weight:bold;
}

input,
select{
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

.search-box{
    display:flex;
    margin-bottom:15px;
}

.search-box input{
    margin-bottom:0;
    border-radius:5px 0 0 5px;
}

.search-box button{
    width:150px;
    border-radius:0 5px 5px 0;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

table th{
    background:#007bff;
    color:#fff;
    padding:15px 20px;
    text-align:center;
    font-size:17px;
    letter-spacing:0.5px;
}

table td{
    padding:16px 20px;
    border:1px solid #ddd;
    text-align:center;
    font-size:16px;
    line-height:1.8;
}

tr:nth-child(even){
    background:#f9f9f9;
}

.btn-warning{
    background:#ffc107;
    color:#000;
    padding:6px 10px;
    text-decoration:none;
    border-radius:4px;
}

.btn-danger{
    background:#dc3545;
    color:#fff;
    padding:6px 10px;
    text-decoration:none;
    border-radius:4px;
}

.alert-success{
    background:#d4edda;
    color:#155724;
    padding:12px;
    margin-bottom:15px;
    border-radius:5px;
}

.alert-danger{
    background:#f8d7da;
    color:#721c24;
    padding:12px;
    margin-bottom:15px;
    border-radius:5px;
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
Add Student
</div>

<div class="card-body">

<form action="{{ url('/student/store') }}" method="POST">

@csrf

<label>Student Name</label>
<input type="text" name="name" value="{{ old('name') }}">

<label>Roll Number</label>
<input type="text" name="roll_no" value="{{ old('roll_no') }}">

<label>Email</label>
<input type="email" name="email" value="{{ old('email') }}">

<label>Phone</label>
<input type="text" name="phone" value="{{ old('phone') }}">

<label>Classroom</label>

<select name="classroom_id">

<option value="">Select Classroom</option>

@foreach($classrooms as $classroom)

<option value="{{ $classroom->id }}">
{{ $classroom->name }} - {{ $classroom->section }}
</option>

@endforeach

</select>

<button type="submit">
Save Student
</button>

</form>

</div>

</div>

</div>

<div class="right">

<div class="card">

<div class="card-header">
Student Directory
</div>

<div class="card-body">

<form method="GET" action="{{ url('/student') }}" class="search-box">

<input type="text"
name="search"
placeholder="Search Student..."
value="{{ request('search') }}">

<button type="submit">
Search
</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Roll No</th>
<th>Email</th>
<th>Phone</th>
<th>Classroom</th>
<th>Action</th>
</tr>

@forelse($students as $student)

<tr>

<td>{{ $student->id }}</td>
<td>{{ $student->name }}</td>
<td>{{ $student->roll_no }}</td>
<td>{{ $student->email }}</td>
<td>{{ $student->phone }}</td>
<td>{{ $student->classroom->name }}</td>

<td>

<a href="{{ url('/student/edit/'.$student->id) }}" class="btn-warning">
Edit
</a>

<a href="{{ url('/student/delete/'.$student->id) }}"
class="btn-danger"
onclick="return confirm('Delete this student?')">
Delete
</a>

</td>

</tr>

@empty

<tr>
<td colspan="7">No Students Found</td>
</tr>

@endforelse

</table>

<br>

{{ $students->links() }}

</div>

</div>

</div>

</div>

</div>

</body>
</html>
