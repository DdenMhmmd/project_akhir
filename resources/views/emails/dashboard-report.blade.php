<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Report</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #a04100; color: white; padding: 15px; text-align: center; border-radius: 8px; }
        .stats { display: flex; flex-wrap: wrap; gap: 15px; margin: 20px 0; }
        .stat-card { background: #f8fafc; padding: 15px; border-radius: 10px; flex: 1; min-width: 120px; text-align: center; }
        .stat-value { font-size: 24px; font-weight: bold; color: #a04100; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .footer { margin-top: 30px; font-size: 12px; color: #777; text-align: center; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Sympus Dashboard Report</h2>
    </div>

    <p>Hello,</p>
    <p>Here is the latest dashboard summary from <strong>Sympus</strong>.</p>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-value">{{ $data['total_types'] }}</div>
            <div>Unit Types</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $data['total_units'] }}</div>
            <div>Total Units</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $data['total_ratings'] }}</div>
            <div>Total Ratings</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ number_format($data['average_rating'], 1) }}</div>
            <div>Average Rating</div>
        </div>
    </div>

    <h3>Recent Ratings & Feedback</h3>
    <table>
        <thead>
            <tr><th>Unit</th><th>Reviewer</th><th>Rating</th><th>Comment</th><th>Date</th></tr>
        </thead>
        <tbody>
            @foreach($data['recent_ratings'] as $rating)
            <tr>
                <td>{{ $rating->unit->nama ?? '-' }}</td>
                <td>{{ $rating->reviewer_name ?? 'Anonymous' }}</td>
                <td>{{ number_format($rating->rating,1) }} ★</td>
                <td>{{ Str::limit($rating->comment, 50) }}</td>
                <td>{{ $rating->created_at->format('d M Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if(!empty($data['user_message']))
        <p><strong>Note from sender:</strong> {{ $data['user_message'] }}</p>
    @endif

    <div class="footer">
        &copy; {{ date('Y') }} Sympus. All rights reserved.<br>
        This is an automated report from your Sympus Admin Dashboard.
    </div>
</div>
</body>
</html>
