<!DOCTYPE html>
<html>
<head>
    <title>KSL Registrations Export</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .title { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="title">
        <h2>KSL Registrations</h2>
        @if(request('status'))
            <p>Status: {{ ucfirst(request('status')) }}</p>
        @endif
        <p>Generated: {{ date('Y-m-d H:i:s') }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Location</th>
                <th>Category</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registrations as $key => $reg)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $reg->name }}</td>
                <td>{{ $reg->email ?? 'N/A' }}</td>
                <td>{{ $reg->phone }}</td>
                <td>{{ $reg->location }}</td>
                <td>{{ $reg->category }}</td>
                <td>{{ ucfirst($reg->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>