<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance Management</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

.container{
    max-width:1100px;
    margin:auto;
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
    font-size:22px;
    font-weight:bold;
}

.card-body{
    padding:20px;
}

.row{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.col{
    flex:1;
}

label{
    display:block;
    margin-bottom:5px;
    font-weight:bold;
}

select,
input[type=date]{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    margin-bottom:15px;
}

button{
    background:#007bff;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th{
    background:#007bff;
    color:white;
    padding:12px;
}

table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

.alert-success{
    background:#d4edda;
    color:#155724;
    padding:10px;
    border-radius:5px;
    margin-bottom:15px;
}

.alert-danger{
    background:#f8d7da;
    color:#721c24;
    padding:10px;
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

<div class="card">

<div class="card-header">
Attendance Management
</div>

<div class="card-body">

<form action="{{ url('/attendance/load') }}" method="POST">

@csrf

<div class="row">

    <div class="col">

        <label>Select Classroom</label>

        <select name="classroom_id" required>

            <option value="">Select Classroom</option>

            @foreach($classrooms as $classroom)

            <option value="{{ $classroom->id }}"
                {{ isset($classroom_id) && $classroom_id == $classroom->id ? 'selected' : '' }}>

                {{ $classroom->name }} - {{ $classroom->section }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="col">

        <label>Select Date</label>

        <input type="date"
               name="attendance_date"
               value="{{ $attendance_date ?? date('Y-m-d') }}"
               required>

    </div>

</div>

<button type="submit">
    Load Students
</button>

</form>

@if(isset($students))

<hr>

<form action="{{ url('/attendance/store') }}" method="POST">

@csrf

<input type="hidden"
       name="classroom_id"
       value="{{ $classroom_id }}">

<input type="hidden"
       name="attendance_date"
       value="{{ $attendance_date }}">

<table>

<tr>
    <th>ID</th>
    <th>Roll No</th>
    <th>Student Name</th>
    <th>Classroom</th>
    <th>Date</th>
    <th>Present</th>
    <th>Absent</th>
    <th>Late</th>
</tr>

@foreach($students as $student)

<tr>

    <td>{{ $student->id }}</td>

    <td>{{ $student->roll_no }}</td>

    <td>{{ $student->name }}</td>

    <td>{{ $student->classroom->name }}</td>

    <td>{{ $attendance_date }}</td>

    <td>
        <input type="radio"
               name="status[{{ $student->id }}]"
               value="Present"
               checked>
    </td>

    <td>
        <input type="radio"
               name="status[{{ $student->id }}]"
               value="Absent">
    </td>

    <td>
        <input type="radio"
               name="status[{{ $student->id }}]"
               value="Late">
    </td>

</tr>

@endforeach

</table>
<br>

@if(isset($attendances) && $attendances->count() > 0)

<br><br>

<h2>Attendance Records</h2>

<table>

<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Classroom</th>
    <th>Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

@foreach($attendances as $attendance)

<tr>

    <td>{{ $attendance->id }}</td>

    <td>{{ $attendance->student->name }}</td>

    <td>{{ $attendance->classroom->name }}</td>

    <td>{{ $attendance->attendance_date }}</td>

    <td>{{ $attendance->status }}</td>

    <td>

        <a href="{{ url('/attendance/edit/'.$attendance->id) }}">
            Edit
        </a>

        |

        <a href="{{ url('/attendance/delete/'.$attendance->id) }}"
           onclick="return confirm('Delete Attendance?')">
            Delete
        </a>

    </td>

</tr>

@endforeach

</table>

@endif

<button type="submit">
    Save Attendance
</button>

</form>

@endif

</div>

</div>

</div>

</body>
</html>