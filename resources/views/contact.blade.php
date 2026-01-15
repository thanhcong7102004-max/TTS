<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contact</title>
</head>
<body>
    <h1>Contact Form</h1>

    <form action="{{ route('contact.submit') }}" method="POST">
        @csrf

        <p>
            <label>Name:</label><br>
            <input type="text" name="name">
        </p>

        <p>
            <label>Email:</label><br>
            <input type="email" name="email">
        </p>

        <button type="submit">Submit</button>
    </form>
</body>
</html>
