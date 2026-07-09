<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0 text-center">Todo List</h3>
                </div>

                <div class="card-body">

                    <!-- Form -->
                    <form action="{{ route('add') }}" method="POST" class="mb-4">
                        @csrf
                        <div class="input-group">
                            <input
                                type="text"
                                class="form-control"
                                name="input"
                                placeholder="e.g. Doing dishes"
                                required>
                            <button class="btn btn-primary" type="submit">
                                Add
                            </button>
                        </div>
                    </form>

                    <!-- Todo Items -->
                    <ul class="list-group">
                        @foreach($lists as $list)
                            <li class="list-group-item">{{ $list["input"] }}</li>
                        @endforeach
                    </ul>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>