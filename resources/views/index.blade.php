<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Todo List</title>

    <!-- Font & Tailwind -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }
        .glass { background: rgba(255,255,255,0.7); backdrop-filter: blur(6px); }
        .transition-fast { transition: all .15s ease-in-out; }
    </style>
</head>
<body class="bg-gradient-to-b from-gray-50 to-gray-100 min-h-screen p-6">

    <div class="max-w-4xl mx-auto">

        <header class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl md:text-4xl font-semibold text-gray-800">My Todo Lists</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola tugas harian Anda dengan cepat dan terorganisir.</p>
            </div>

            <div class="text-right text-sm text-gray-500">
                <span class="block">Logged in as <strong class="text-gray-700">Guest</strong></span>
                <span class="block mt-1">Last sync: <strong class="text-gray-600">{{ now()->format('d M Y, H:i') }}</strong></span>
            </div>
        </header>

        <!-- CREATE LIST -->
        <section class="mb-6">
            <div class="glass border border-gray-200 rounded-xl p-4 shadow-sm">
                <form action="{{ route('list.store') }}" method="POST" class="flex flex-col md:flex-row gap-3">
                    @csrf
                    <input 
                        type="text" 
                        name="name" 
                        placeholder="Nama List Baru..."
                        class="flex-1 px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-200 transition-fast"
                        required
                        aria-label="Nama List Baru"
                    >
                    <button type="submit" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow transition-fast">
                        <!-- simple plus icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Add List
                    </button>
                </form>
            </div>
        </section>

        <!-- LISTS -->
        <section class="space-y-5">
            @forelse ($lists as $list)
                <div class="bg-white rounded-2xl p-5 shadow-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-800">{{ $list->name }}</h2>
                            <p class="text-sm text-gray-500 mt-1">{{ $list->tasks->count() }} task{{ $list->tasks->count() > 1 ? 's' : '' }}</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- add task form (compact) -->
                            <form action="{{ route('task.store') }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="list_id" value="{{ $list->id }}">
                                <input 
                                    type="text" 
                                    name="title" 
                                    placeholder="Tambah task..."
                                    class="px-3 py-2 rounded-md border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-200 transition-fast"
                                    required
                                >
                                <button class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-md shadow transition-fast">Add</button>
                            </form>
                        </div>
                    </div>

                    <ul class="mt-4 space-y-2">
                        @foreach ($list->tasks as $task)
                            <li class="flex items-center justify-between gap-4 p-3 border border-gray-100 rounded-lg hover:shadow-sm transition-fast">
                                <div class="flex items-center gap-4 min-w-0">
                                    <form action="{{ route('task.toggle', $task) }}" method="POST" class="flex-shrink-0">
                                        @csrf
                                        <button class="w-9 h-9 rounded-full flex items-center justify-center transition-fast
                                            {{ $task->is_done ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                            @if($task->is_done)
                                                <!-- check -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            @else
                                                <!-- circle -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="9" stroke-width="2"/></svg>
                                            @endif
                                        </button>
                                    </form>

                                    <div class="min-w-0">
                                        <div id="task-text-{{ $task->id }}" class="text-sm leading-tight {{ $task->is_done ? 'line-through text-gray-400' : 'text-gray-800' }}">
                                            {{ $task->title }}
                                        </div>
                                        <div class="text-xs mt-1 text-gray-400">
                                            <span class="inline-block mr-2 px-2 py-0.5 rounded {{ $task->is_done ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                                                {{ $task->is_done ? 'Selesai' : 'Belum Selesai' }}
                                            </span>
                                            <span>{{ $task->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <button onclick="toggleEdit({{ $task->id }})" class="text-sm text-blue-600 hover:underline">Edit</button>

                                    <form action="{{ route('task.destroy', $task) }}" method="POST" onsubmit="return confirm('Hapus task ini?');">
                                        @csrf @method('DELETE')
                                        <button class="text-sm text-red-600 hover:underline">Delete</button>
                                    </form>
                                </div>

                                <!-- EDIT FORM (HIDDEN) -->
                                <form id="edit-form-{{ $task->id }}" 
                                      action="{{ route('task.update', $task) }}" 
                                      method="POST"
                                      class="hidden absolute z-50 bg-white p-4 rounded-lg shadow-md border border-gray-100 mt-2"
                                      style="right:1rem;">
                                    @csrf
                                    @method('PUT')

                                    <div class="flex gap-2">
                                        <input 
                                            type="text" 
                                            name="title"
                                            value="{{ $task->title }}"
                                            class="px-3 py-2 rounded-md border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-200"
                                            required
                                        >
                                        <button class="bg-blue-600 text-white px-3 py-2 rounded-md">Save</button>
                                        <button type="button" onclick="toggleEdit({{ $task->id }})" class="bg-gray-100 px-3 py-2 rounded-md">Cancel</button>
                                    </div>
                                </form>

                            </li>
                        @endforeach
                    </ul>
                </div>
            @empty
                <div class="bg-white rounded-2xl p-8 shadow-sm text-center text-gray-500">
                    <p class="text-lg">Belum ada daftar. Tambahkan list pertama Anda sekarang.</p>
                </div>
            @endforelse
        </section>

    </div>

    <script>
        function toggleEdit(id) {
            const text = document.getElementById('task-text-' + id);
            const form = document.getElementById('edit-form-' + id);

            if (!form || !text) return;
            form.classList.toggle('hidden');
            text.classList.toggle('hidden');
        }
    </script>

</body>
</html>
