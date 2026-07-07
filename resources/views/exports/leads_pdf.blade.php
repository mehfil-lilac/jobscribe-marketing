<!DOCTYPE html>
<html>
<head>
    <title>Leads Export</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; }
        th { background-color: #f3f4f6; font-weight: bold; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Leads Export</h2>
        <p>Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Company</th>
                <th>Industry</th>
                <th>Location</th>
                <th>Source</th>
                <th>Phone</th>
                <th>Contact Person</th>
                <th>Status</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @foreach($leads as $lead)
            <tr>
                <td>{{ $lead->id }}</td>
                <td>{{ $lead->company_name }}</td>
                <td>{{ $lead->industry }}</td>
                <td>{{ $lead->location }}</td>
                <td>{{ $lead->lead_source }}</td>
                <td>{{ $lead->phone }}<br>{{ $lead->whatsapp ? 'WA: '.$lead->whatsapp : '' }}</td>
                <td>{{ $lead->contact_person_name }}<br>{{ $lead->contact_person_phone }}</td>
                <td>{{ $lead->status }}</td>
                <td>{{ $lead->created_at->format('Y-m-d') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
