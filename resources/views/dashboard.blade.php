<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Task Manager
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="/tasks" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="title"
                        class="border p-2 flex-1 rounded"
                        placeholder="New Task" required>
                    <button class="bg-blue-500 text-white px-4 rounded">Add</button>
                </form>

                @foreach($tasks as $task)
                    <div class="flex items-center justify-between mb-2 p-2 border rounded">
                        <form method="POST" action="/tasks/{{ $task->id }}">
                            @csrf
                            @method('PATCH')
                            <button class="mr-2">
                                {{ $task->is_done ? '✔' : '❌' }}
                            </button>
                        </form>

                        <span class="{{ $task->is_done ? 'line-through text-gray-400' : '' }}">
                            {{ $task->title }}
                        </span>

                        <form method="POST" action="/tasks/{{ $task->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 ml-4">Delete</button>
                        </form>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
</x-app-layout>