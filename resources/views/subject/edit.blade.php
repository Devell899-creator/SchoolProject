<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Subject</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.edit-container{
    max-width:600px;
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
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
    margin-bottom:10px;
}

.update-btn{
    background:#007bff;
}

.update-btn:hover{
    background:#0056b3;
}

.delete-btn{
    background:#dc3545;
}

.delete-btn:hover{
    background:#b52b38;
}

.back-btn{
    display:block;
    width:100%;
    text-align:center;
    text-decoration:none;
    background:#6c757d;
    color:#fff;
    padding:12px;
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

<h2>Edit Subject</h2>

@if(session('success'))
<div class="alert" style="background:#d4edda;color:#155724;">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div class="alert">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Update Form -->
<form action="{{ url('/subject/update/'.$subject->id) }}" method="POST">

    @csrf

    <label>Subject Name</label>
    <input type="text"
           name="name"
           value="{{ old('name', $subject->name) }}"
           required>

    <label>Subject Code</label>
    <input type="text"
           name="code"
           value="{{ old('code', $subject->code) }}"
           required>

    <label>Credit Hours</label>
    <input type="number"
           name="credit_hours"
           value="{{ old('credit_hours', $subject->credit_hours) }}"
           required>

    <button type="submit" class="update-btn">
        Update Subject
    </button>

</form>

<!-- Delete Button -->
<a href="{{ url('/subject/delete/'.$subject->id) }}"
   onclick="return confirm('Are you sure you want to delete this subject?')">
</a>

<br>

</div>

</body>
</html>
