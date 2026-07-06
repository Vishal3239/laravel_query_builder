<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Details</title>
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
            max-width: 700px;
            margin: 0 auto;
        }

        .page-title {
            font-weight: 600;
            color: #2d2d2d;
            margin-bottom: 5px;
        }

        .subtitle {
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .profile-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #4f46e5;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 600;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px solid #f0f1f3;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #9ca3af;
            font-size: 13px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            color: #1f2937;
            font-size: 15px;
            font-weight: 500;
        }

        .badge-active {
            background: #d1fae5;
            color: #065f46;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-back {
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
        }

        .btn-edit {
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 500;
            background: #4f46e5;
            border: none;
        }

        .btn-edit:hover {
            background: #4338ca;
        }
    </style>
</head>

<body>
    <div class="container mt-5 mb-5">
        <div class="card-wrapper">
            

            <div class="d-flex align-items-center gap-3 mb-4">
                
                <div>
                    <h2 class="page-title">{{ $data->name }}</h2>
                    <p class="subtitle mb-0">User ID: #{{ $data->id }}</p>
                </div>
            </div>

            <div class="info-row">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $data->email }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Age</span>
                <span class="info-value">{{ $data->age }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">City</span>
                <span class="info-value">{{ $data->city }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Salary</span>
                <span class="info-value">₹{{ number_format($data->salery, 2) }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Status</span>
                <span class="info-value">
                    @if ($data->status)
                        <span class="badge-active">Active</span>
                    @else
                        <span class="badge-inactive">Inactive</span>
                    @endif
                </span>
            </div>

            <div class="mt-4 d-flex gap-2">
                <a href="{{route('user.edit',$data->id)}}" class="btn btn-primary btn-edit">Edit</a>
                <a href="{{route('user.index')}}" class="btn btn-outline-secondary btn-back">Back to List</a>
            </div>

        </div>
    </div>
</body>

</html>
