<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Student</title>
</head>
<body>
    <h1>Add New Student</h1>

    @if($errors->any())
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 12px;">
            <strong>Please resolve the following errors:</strong>
            <ul>
                @foreach($errors->all() as $validationMessage)
                    <li>{{ $validationMessage }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/students" method="POST">
        @csrf

        <div>
            <label for="name">Full Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>
        <br>

        <div>
            <label for="email">Email Address</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>
        <br>

        <div>
            <label for="phone">Contact Number</label><br>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
        </div>
        <br>

        <div>
            <label for="address">Address</label><br>
            <textarea id="address" name="address">{{ old('address') }}</textarea>
        </div>
        <br>

        <div>
            <label for="date_of_birth">Date of Birth</label><br>
            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
        </div>
        <br>

        <button type="submit">Save Student</button>
    </form>

    <br>
    <a href="/students">Back to Students Directory</a>
</body>
</html>
