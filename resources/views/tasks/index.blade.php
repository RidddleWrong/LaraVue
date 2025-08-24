<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
<div class="w-full max-w-lg bg-white shadow-md rounded-lg p-6">
    <h1 class="text-2xl font-bold mb-4 text-center">Task Manager (Blade +
        JS)</h1>

    @if($errors->any())
        <div class="text-red-500 m-2">
            @foreach($errors->all() as $error)
                <span>{{ $error }}</span>
            @endforeach
        </div>
    @endif

    <!-- Adding Task -->
    <form action="{{ route('tasks.store') }}" method="POST"
          class="flex gap-2 mb-4">
        @csrf
        <input type="text" name="title" placeholder="New task"
               class="border p-2 flex-1 rounded focus:outline-none focus:ring-2 focus:ring-blue-400">
        <button class="bg-blue-500 hover:bg-blue-600 p-2 rounded text-white">
            Add
        </button>
    </form>

    <!-- Task List -->
    <ul class="space-y-2">
        @foreach($tasks as $task)
            <li class="flex justify-between p-3 rounded bg-gray-50">

                <div class="flex gap-2">
                    <form action="{{ route('tasks.update', $task) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="completed" value="0">
                        <input type="checkbox" name="completed" value="1"
                               onclick="this.form.submit()" {{ $task->completed ? 'checked' : '' }}>
                    </form>

                    <span id="task-title-{{ $task->id }}"
                          class="{{ $task->completed ? 'line-through text-gray-400' : '' }}">
                        {{ $task->title }}
                    </span>

                    <form id="form-edit-task-{{ $task->id }}"
                          action="{{ route('tasks.update', $task) }}"
                          method="POST" class="hidden flex gap-2">
                        @csrf
                        @method('PATCH')
                        <input type="text" name="title"
                               value="{{ $task->title }}"
                               class="border rounded p-1">
                        <button
                            class="bg-green-500 hover:bg-green-600 text-white rounded px-3 py-1 text-sm">
                            Save
                        </button>
                    </form>
                </div>

                <div class="flex gap-2">
                    <button onclick="toggleEditForm({{ $task->id }})"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white rounded px-3 py-1 text-sm">
                        Edit
                    </button>

                    <form action="{{ route('tasks.destroy', $task) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                            Delete
                        </button>
                    </form>
                </div>
            </li>
        @endforeach
    </ul>
</div>
<script>
    function toggleEditForm(id) {
        document.getElementById('form-edit-task-' + id).classList.toggle('hidden');
        document.getElementById('task-title-' + id).classList.toggle('hidden');
    }
</script>
</body>
</html>
