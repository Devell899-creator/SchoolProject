<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.edit-container{
    max-width:650px;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 12px rgba(0,0,0,.1);
}

.edit-container h2{
    text-align:center;
    color:#333;
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:6px;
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
    border:none;
    border-radius:5px;
    color:#fff;
    font-size:16px;
    cursor:pointer;
    margin-bottom:10px;
}

.update-btn{
    background:#007bff;
}

.update-btn:hover{
    background:#0056b3;
}

.delete-btn{
    display:block;
    width:100%;
    padding:12px;
    background:#dc3545;
    color:#fff;
    text-align:center;
    text-decoration:none;
    border-radius:5px;
    box-sizing:border-box;
    margin-bottom:10px;
}

.delete-btn:hover{
    background:#b52b38;
}

.back-btn{
    display:block;
    width:100%;
    padding:12px;
    background:#6c757d;
    color:#fff;
    text-align:center;
    text-decoration:none;
    border-radius:5px;
    box-sizing:border-box;
}

.back-btn:hover{
    background:#545b62;
}

.alert{
    background:#f8d7da;
    color:#721c24;
    padding:12px;
    border-radius:5px;
    margin-bottom:15px;
}

.alert ul{
    margin:0;
    padding-left:20px;
}

</style>

</head>
<body>

<div class="edit-container">

<h2>Edit Student</h2>

@if($errors->any())
<div class="alert">
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif

<form action="{{ url('/student/update/'.$student->id) }}" method="POST">

@csrf

<label>Student Name</label>
<input type="text"
name="name"
value="{{ old('name',$student->name) }}"
required>

<label>Roll Number</label>
<input type="text"
name="roll_no"
value="{{ old('roll_no',$student->roll_no) }}"
required>

<label>Email</label>
<input type="email"
name="email"
value="{{ old('email',$student->email) }}"
required>

<label>Phone</label>
<input type="text"
name="phone"
value="{{ old('phone',$student->phone) }}"
required>

<label>Classroom</label>

<select name="classroom_id" required>

@foreach($classrooms as $classroom)

<option value="{{ $classroom->id }}"
{{ $student->classroom_id == $classroom->id ? 'selected' : '' }}>

{{ $classroom->name }} - {{ $classroom->section }}

</option>

@endforeach

</select>

<button type="submit" class="update-btn">
Update Student
</button>

</form>

<a href="{{ url('/student/delete/'.$student->id) }}"
onclick="return confirm('Are you sure you want to delete this student?')">
</a>

</div>

</body>
</html>
