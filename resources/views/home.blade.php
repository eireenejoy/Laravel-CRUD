<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @auth
    {{-- Display the currently logged in user --}}
    <p>You are now logged in as <strong>{{ auth()->user()->name }}</strong></p>

    {{-- Add task form --}}
    <section class="tasklist">
        <h1>Task List</h1>
        <form action="/tasks" method="POST">
            @csrf
            <input name="title" type="text" placeholder="Task Title">
            <input name="due_date" type="datetime-local">
            <button type="submit">Add Task</button>
        </form>

        {{-- Display task list --}}
        <ul>
            @forelse($tasks as $task)
                <li>
                    <strong>{{ $task->title }} (Due: {{ $task->due_date }})</strong>
                    {{-- Edit task --}}
                    <a href="{{ url('/edit/' . $task->id) }}">Edit</a>

                    {{-- Delete task --}}
                    <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </li>

            @empty
                <li>No tasks yet.</li>
            @endforelse
        </ul>
    </section>

    {{--Log out form--}}
    <form action="/logout" method="POST">
        @csrf
        <button type="submit">Logout</button> 
    </form>

    {{-- Redirect here if not logged in --}}
    @else
        {{-- Registration form --}}
        <section class="register">
            <h1>Manage your tasks</h1>
            <form action="/register" method="POST">
                @csrf
                <input name="name" type="name" placeholder="Enter your username">
                <input name="email" type="email" placeholder="Enter your email">
                <input name="password" type="password" placeholder="Enter your password">
                <input name="password_confirmation" type="password" placeholder="Confirm your password">
                <button>Register</button>
            </form>
        </section>

        {{-- Log in form --}}
        <section class="login">
            <form action="/login" method="POST">
                @csrf
                <input name="login_email" type="email" placeholder="Enter your email">
                <input name="login_password" type="password" placeholder="Enter your password">
                <button>Log in</button>
            </form>
        </section>
    @endauth
</body>
</html>