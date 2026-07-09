<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-warning">
                    <h3 class="mb-0 text-dark">Edit Student</h3>
                </div>

                <div class="card-body">

                    <form action="{{ route('test.updateData', $student->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <input
                                type="hidden"
                                name="id"
                                value="{{ $student->id }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">First Name</label>
                            <input
                                type="text"
                                name="first_name"
                                class="form-control"
                                value="{{ $student->first_name }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Last Name</label>
                            <input
                                type="text"
                                name="last_name"
                                class="form-control"
                                value="{{ $student->last_name }}"
                                required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ $student->email }}"
                                required>
                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="{{ url('/') }}" class="btn btn-secondary">
                                Back
                            </a>

                            <div>
                                <button type="reset" class="btn btn-outline-secondary">
                                    Reset
                                </button>

                                <button type="submit" class="btn btn-warning text-white">
                                    Update Student
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>