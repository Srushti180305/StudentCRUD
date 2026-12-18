<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/students/{{ $student->id }}">
        @csrf
        @method('PUT')

        <p>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name', $student->name) }}">
        </p>

        <p>
            <label>Email:</label><br>
            <input type="text" name="email" value="{{ old('email', $student->email) }}">
        </p>

        <button type="submit">Update</button>
    </form>

    <p><a href="/students">Back to list</a></p>
</body>
</html>