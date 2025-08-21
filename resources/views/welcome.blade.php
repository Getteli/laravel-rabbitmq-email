<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enviar Emails</title>
</head>
<body>
    <h1>Enviar Emails</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ route('emails.store') }}" method="POST">
        @csrf
        <label for="emails">Digite os emails separados por vírgula:</label><br>
        <input type="text" name="emails" id="emails" required><br><br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>
