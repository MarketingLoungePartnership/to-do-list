@use('Illuminate\Support\Facades\Vite')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MLP To-Do</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-body-tertiary">
    <div class="container text-center">
        <nav class="navbar bg-body-tertiary">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="MLP Logo">
                </a>
            </div>
        </nav>
        <div class="row gx-5 mb-5">
            <div class="col col-4 pr-8">
                <form class="text-start mb-3" method="POST" action="/tasks">
                    @csrf
                    <div class="mb-3">
                        <input type="text" class="form-control" id="description" name="description" placeholder="Insert task name">
                    </div>
                    <div class="d-grid gap-2">
                        <button class="btn btn-primary todo" type="submit">Add</button>
                    </div>
                </form>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="list-style-type:none;" class="m-0 p0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <div class="col col-8 p-4 bg-white border rounded">
                <table class="table text-start">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Task</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tasks as $task)
                            <tr @if ($loop->last) style="border-color:white" @endif>
                                <td>{{ $task->id }}</td>
                                <td @if($task->completed) class="text-decoration-line-through" @endif>{{ $task->description }}</td>
                                <td class="text-end">
                                    @if(! $task->completed)
                                        <form class="d-inline" action="{{ route('tasks.complete', ['task' => $task]) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="complete" value="1" />
                                            <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i></button>
                                        </form>

                                        <form class="d-inline" action="{{ route('tasks.destroy', ['task' => $task]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <footer class="text-center">
        Copyright &copy; {{ now()->format('Y') }} All Rights Reserved.
    </footer>
</body>
</html>
