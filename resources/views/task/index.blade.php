<!DOCTYPE html>
<html>
<head>
  <title>Simple Task Manager</title>
  <style>
    body { font-family: sans-serif; margin: 40px; }
    form { margin-bottom: 20px; }
    li { margin-bottom: 8px; }
  </style>
</head>
<body>
  <h1>Task Manager ✅</h1>

  <form method="POST" action="{{ route('tasks.store') }}">
    @csrf
    <input type="text" name="title" placeholder="Enter new task">
    <button type="submit">Add</button>
  </form>

  <ul>
    @foreach ($tasks as $task)
      <li>
        <form style="display:inline" method="POST" action="{{ route('tasks.update', $task) }}">
          @csrf
          @method('PUT')
          <button type="submit">{{ $task->completed ? 'Undo' : 'Done' }}</button>
        </form>

        {{ $task->title }}

        <form style="display:inline" method="POST" action="{{ route('tasks.destroy', $task) }}">
          @csrf
          @method('DELETE')
          <button type="submit">Delete</button>
        </form>
      </li>
    @endforeach
  </ul>
</body>
</html>
