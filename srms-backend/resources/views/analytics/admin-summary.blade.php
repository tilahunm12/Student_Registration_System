<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SRMS Analytics Summary</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #172033; font-size: 11px; }
        h1 { margin: 0 0 4px; font-size: 22px; }
        .muted { color: #64748b; }
        .cards { width: 100%; border-collapse: collapse; margin: 16px 0; }
        .cards td { border: 1px solid #cbd5e1; padding: 10px; background: #f8fafc; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #0f766e; color: #fff; padding: 8px; text-align: left; }
        table.data td { border: 1px solid #cbd5e1; padding: 7px; }
    </style>
</head>
<body>
    <h1>SRMS Admin Analytics Summary</h1>
    <div class="muted">Generated {{ $generatedAt->format('F d, Y H:i') }}</div>

    <table class="cards">
        <tr>
            <td><strong>Total Students</strong><br>{{ $dashboard['totals']['students'] }}</td>
            <td><strong>Total Instructors</strong><br>{{ $dashboard['totals']['instructors'] }}</td>
            <td><strong>Total Departments</strong><br>{{ $dashboard['totals']['departments'] }}</td>
            <td><strong>Attendance Rate</strong><br>{{ $dashboard['attendance_performance']['attendance_rate'] }}%</td>
        </tr>
    </table>

    <h2>Top Students by GPA</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Program</th>
                <th>GPA</th>
                <th>Credits</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row['Student ID'] }}</td>
                    <td>{{ $row['Name'] }}</td>
                    <td>{{ $row['Department'] }}</td>
                    <td>{{ $row['Program'] }}</td>
                    <td>{{ $row['GPA'] }}</td>
                    <td>{{ $row['Credits'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
