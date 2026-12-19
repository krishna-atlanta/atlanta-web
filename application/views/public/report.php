<!DOCTYPE html>
<html>
<head>
    <title>User Analytics Report</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #f4f4f4; }
    </style>
</head>
<body>

<h2>User Analytics Report</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Session</th>
            <th>IP</th>
            <th>Country</th>
            <th>Region</th>
            <th>City</th>
            <th>Page URL</th>
            <th>Action</th>
            <th>Duration (sec)</th>
            <th>Created At</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($analytics as $row): ?>
        <tr>
            <td><?= $row->id ?></td>
            <td><?= $row->session_id ?></td>
            <td><?= $row->ip_address ?></td>
            <td><?= $row->country ?></td>
            <td><?= $row->region ?></td>
            <td><?= $row->city ?></td>
            <td><?= $row->page_url ?></td>
            <td><?= $row->action ?></td>
            <td><?= $row->duration ?></td>
            <td><?= $row->created_at ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
