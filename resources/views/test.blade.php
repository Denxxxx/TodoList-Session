<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Application</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Student CRUD</h3>
        </div>

        <div class="card-body">

            <!-- Create / Update Form -->
            <form action="{{ route('test.addData') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">First Name</label>
                        <input name="first_name" type="text" class="form-control" placeholder="Enter Name">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Last Name</label>
                        <input name="last_name" type="text" class="form-control" placeholder="Enter Last Name">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" placeholder="Enter Email">
                    </div>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-success">Create</button>
                    <button type="button" class="btn btn-warning">Update</button>
                    <button type="reset" class="btn btn-secondary">Clear</button>
                </div>
            </form>

            <hr>

            <!-- Search -->
            <div class="row mb-3">
            <form action="{{ URL('/') }}" method="GET">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search...">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Search</button>
                </div>
            </form>
            </div>

            <!-- Read Table -->
            <table class="table table-bordered table-hover text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($search as $item)
                    <tr>
                        <td>{{$item->id}}</td>
                        <td>{{$item->first_name}}</td>
                        <td>{{$item->last_name}}</td>
                        <td>{{$item->email}}</td>
                        <td>
                            <a href="{{ route('test.editData', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('test.deleteData', $item->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this item?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
                {{ $search->links('pagination::bootstrap-5') }}
            <div>

            </div>
        </div>
    </div>

</div>

</body>
</html>