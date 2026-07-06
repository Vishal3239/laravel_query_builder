<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Users List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .card-wrapper {
            background: #fff;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        }

        .page-title {
            font-weight: 600;
            color: #2d2d2d;
        }

        table thead {
            background: #1f2937;
            color: #fff;
        }

        table thead th {
            border: none;
            padding: 14px;
            font-weight: 500;
        }

        table tbody td {
            vertical-align: middle;
            padding: 14px;
        }

        table tbody tr {
            transition: background 0.2s;
        }

        table tbody tr:hover {
            background: #f8f9fb;
        }

        .badge-active {
            background: #d1fae5;
            color: #065f46;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-icon {
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 13px;
            margin-right: 4px;
        }

        .btn-create {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
        }

        .page {
            width: 250px;
            margin-top: 25px
        }
    </style>
</head>

<body>
    <div class="container mt-5 mb-5">
        <div class="card-wrapper">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="page-title mb-0">Users List</h2>
                <a href="{{ route('user.create') }}" class="btn btn-primary btn-create">+ Create User</a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Age</th>
                            <th>City</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $user)
                            <tr>



                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->age }}</td>
                                <td>{{ $user->city }}</td>
                                <td>₹{{ $user->salery }}</td>
                                <td>
                                    @if ($user->status == 1)
                                        <span class="badge-active">Active</span>
                                    @else
                                        <span class="badge-inactive">Inactive</span>
                                    @endif


                                </td>

                                <td class="text-center">
                                    <a href="{{ route('user.show', $user->id) }}"
                                        class="btn btn-sm btn-outline-secondary btn-icon">View</a>
                                    <a href="{{ route('user.edit', $user->id) }}"
                                        class="btn btn-sm btn-outline-warning btn-icon">Edit</a>
                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon"
                                            onclick="return confirm('Are you sure you want to delete this user?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
            <div class="page">{{ $data->links() }}</div>
        </div>
    </div>
</body>

</html>
