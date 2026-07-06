<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-wrapper {
            background: #fff;
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            max-width: 650px;
            margin: 0 auto;
        }

        .page-title {
            font-weight: 600;
            color: #2d2d2d;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 500;
            color: #374151;
            font-size: 14px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            padding: 10px 14px;
            border: 1px solid #e0e3e8;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: none;
            border-color: #6366f1;
        }

        .mb-3 {
            margin-bottom: 18px !important;
        }

        .btn-save {
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
            background: #4f46e5;
            border: none;
        }

        .btn-save:hover {
            background: #4338ca;
        }

        .btn-cancel {
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
        }

        .alert {
            color: rgb(159, 14, 14);
        }
    </style>
</head>

<body>
    <div class="container mt-5 mb-5">
        <div class="card-wrapper">
            <h2 class="page-title">Create New User</h2>

            <form action="{{ route('user.update',$data->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" value="{{$data->name}}" name="name" class="form-control" placeholder="Enter full name">
                    <span class="alert">
                        @error('name')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" value="{{$data->email}}" name="email" class="form-control" placeholder="Enter email address">
                    <span class="alert">
                        @error('email')
                            {{ $message }}
                        @enderror
                    </span>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Age</label>
                        <input type="number" value="{{$data->age}}" name="age" class="form-control" placeholder="Enter age">
                        <span class="alert">
                            @error('age')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input type="text" value="{{$data->city}}" name="city" class="form-control" placeholder="Enter city">
                        <span class="alert">
                            @error('city')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Salary</label>
                        <input type="number" step="0.01" value="{{$data->salery}}" name="salery" class="form-control"
                            placeholder="Enter salary">
                        <span class="alert">
                            @error('salery')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select value="{{$data->status}}" name="status" class="form-select">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                        <span class="alert">
                            @error('status')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary btn-save">Save User</button>
                    <a href="{{route('user.index')}}" class="btn btn-outline-secondary btn-cancel">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</body>

</html>
