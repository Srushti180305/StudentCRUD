<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
</head>
<body>
    <h1>Add Student</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="/students">
        @csrf

        <p>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
        </p>

        <p>
            <label>Email:</label><br>
            <input type="text" name="email" value="{{ old('email') }}">
        </p>

        <button type="submit">Save</button>
    </form>

    <p><a href="/students">Back to list</a></p>
</body>
</html>