@extends('app')

@section('page_title', 'To Do List')

@section('content')
    <div class="w-full max-w-7xl flex flex-col md:flex-row gap-8">
        <div class="flex flex-col w-full md:w-2/5">
            @include('partials.messages')
            <form method="post" action="{{ route('task.store') }}">
                @csrf
                <div>
                    <label for="name" class="hidden">Name</label>
                    <input type="text"
                           id="name"
                           class="w-full border border-gray-300 rounded px-4 py-3 mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500 text-base"
                           name="name"
                           placeholder="Insert task name" />
                </div>
                <button type="submit" class="w-full bg-[#337ab7] text-white px-4 py-3 rounded text-base cursor-pointer">Add</button>
            </form>
        </div>
        <div class="bg-white shadow rounded w-full md:w-3/5 overflow-hidden p-4">
            <table class="w-full text-left border-collapse text-base">
                <thead>
                <tr class="border-b border-gray-300">
                    <th class="px-5 py-3 w-12">#</th>
                    <th class="px-5 py-3">Task</th>
                    <th class="px-5 py-3 w-24"></th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr class="border-b border-gray-300 last:border-b-0">
                            <td class="px-5 py-3">{{ $task->id }}</td>
                            <td class="px-5 py-3 {{ $task->complete ? 'line-through text-gray-500' : '' }}">{{ $task->name }}</td>
                            <td class="px-5 py-3 flex gap-2">
                                <form action="{{ route('task.update', $task) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-[#5cb85c] text-white px-3 py-1 rounded hover:bg-green-600 cursor-pointer">
                                        &#x2713;
                                    </button>
                                </form>
                                <form action="{{ route('task.destroy', $task) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-[#d9534f] text-white px-3 py-1 rounded hover:bg-red-600 cursor-pointer">
                                        &#x2717;
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
