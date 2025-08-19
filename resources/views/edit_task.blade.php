<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    {{-- Edit task form --}}
    <h1>Edit Task</h1>
    <form action="{{ url('/edit/' . $task->id) }}" method="POST">
        @csrf
        @method('PUT')
        <input name="title" type="text" value="{{ $task->title }}" required>
        <input name="due_date" type="datetime-local">
        <button type="submit">Save changes</button>
    </form>
</body>
</html>