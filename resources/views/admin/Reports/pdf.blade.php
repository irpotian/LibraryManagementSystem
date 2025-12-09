<!DOCTYPE html>
<html>
<head>
    <title>Library Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        h2 { text-align: center; }
        ul { list-style: none; padding: 0; }
        li { margin: 8px 0; }
    </style>
</head>
<body>
    <h2>Reports & Analytics</h2>
    <ul>
        <li>Top Borrowed Book: <strong>{{ $topBook ? $topBook->book->title : 'N/A' }}</strong></li>
        <li>Most Active Student: <strong>{{ $topStudent ? $topStudent->user->name : 'N/A' }}</strong></li>
        <li>Monthly Borrows: <strong>{{ $monthlyBorrows }}</strong></li>
    </ul>
</body>
</html>