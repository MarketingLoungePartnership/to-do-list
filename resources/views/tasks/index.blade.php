@extends('app')

@section('page_title', 'To Do List')

@section('content')
    <div class="w-full max-w-7xl flex flex-col md:flex-row gap-8">
        <div class="flex flex-col w-full md:w-2/5">
            <input type="text"
                   placeholder="Insert task name"
                   class="border border-gray-300 rounded px-4 py-3 mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500 text-base">
            <button class="bg-[#337ab7] text-white px-4 py-3 rounded text-base cursor-pointer">
                Add
            </button>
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
                <tr class="border-b border-gray-300 last:border-b-0">
                    <td class="px-5 py-3">1</td>
                    <td class="px-5 py-3">Task 1</td>
                    <td class="px-5 py-3 flex gap-2">
                        <button class="bg-[#5cb85c] text-white px-3 py-1 rounded hover:bg-green-600 cursor-pointer">
                            &#x2713;
                        </button>
                        <button class="bg-[#d9534f] text-white px-3 py-1 rounded hover:bg-red-600 cursor-pointer">
                            &#x2717;
                        </button>
                    </td>
                </tr>
                <tr class="border-b last:border-b-0">
                    <td class="px-5 py-3">2</td>
                    <td class="px-5 py-3 line-through text-gray-500">Task 2</td>
                    <td class="px-5 py-3 flex gap-2">
                        <button class="bg-[#5cb85c] text-white px-3 py-1 rounded hover:bg-green-600 cursor-pointer">
                            &#x2713;
                        </button>
                        <button class="bg-[#d9534f] text-white px-3 py-1 rounded hover:bg-red-600 cursor-pointer">
                            &#x2717;
                        </button>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
