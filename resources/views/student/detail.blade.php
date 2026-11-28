<!DOCTYPE html>
<html>
<head>
    <title>Student Detail</title>
</head>
<body>
<h1>{{ $student->name }}</h1>

<table border="1" cellpadding="8">
    <tr><th>ID</th><td>{{ $student->id }}</td></tr>
    <tr><th>Name</th><td>{{ $student->name }}</td></tr>
    <tr><th>Email</th><td>{{ $student->email }}</td></tr>
    <tr><th>Phone</th><td>{{ $student->phone }}</td></tr>
    <tr><th>Address</th><td>{{ $student->address ?? '—' }}</td></tr>
    <tr><th>Date of Birth</th><td>{{ $student->date_of_birth ?? '—' }}</td></tr>
    <tr><th>Created</th><td>{{ $student->created_at }}</td></tr>
    <tr><th>Updated</th><td>{{ $student->updated_at }}</td></tr>
</table>

<br>
<a href="/students/{{ $student->id }}/edit">Edit this student</a> |
<a href="/students">Back to Students</a>
</body>
</html>