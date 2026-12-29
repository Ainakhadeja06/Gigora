<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gigora Applications Report</title>
<style>
@page { margin: 28px 34px; }
body { font-family: "DejaVu Sans", sans-serif; color: #172936; font-size: 10px; }
h1 { color: #087f73; margin: 0 0 5px; font-size: 24px; }
h2 { margin: 0 0 16px; font-size: 16px; }
p { margin: 5px 0 10px; }
.meta { color: #53666f; margin-bottom: 14px; }
table { width: 100%; border-collapse: collapse; table-layout: fixed; margin-top: 10px; }
thead { display: table-header-group; }
th { background: #104e4a; color: white; text-align: left; padding: 7px 5px; font-size: 9px; }
td { border-bottom: 1px solid #d8e1e3; padding: 7px 5px; word-wrap: break-word; vertical-align: top; }
tr { page-break-inside: avoid; }
.small { color: #53666f; font-size: 9px; }
</style>
</head>
<body>
<h1>Gigora</h1>
<h2>Job Applications Report</h2>
<p class="meta">Generated: <?= esc(date('d M Y, H:i')) ?> (MYT) &nbsp; | &nbsp; Total records: <?= count($applications) ?> &nbsp; | &nbsp; Status: <?= esc($status ?: 'All') ?></p>
<?php if ($keyword !== ''): ?><p>Search: <?= esc($keyword) ?></p><?php endif; ?>
<table>
    <thead><tr><th style="width:6%">ID</th><th style="width:22%">Job title</th><th style="width:19%">Company</th><th style="width:19%">Applicant</th><th style="width:12%">Applied</th><th style="width:11%">Status</th><th style="width:11%">Completion</th></tr></thead>
    <tbody>
    <?php foreach ($applications as $row): ?>
        <tr>
            <td><?= esc($row['id']) ?></td>
            <td><?= esc($row['job_title']) ?></td>
            <td><?= esc($row['company']) ?></td>
            <td><?= esc($row['applicant_name']) ?></td>
            <td><?= esc(substr($row['created_at'], 0, 10)) ?></td>
            <td><?= esc($row['status']) ?></td>
            <td><?= $row['completed_at'] ? 'Completed' : 'Not completed' ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$applications): ?><tr><td colspan="7">No applications match the selected filters.</td></tr><?php endif; ?>
    </tbody>
</table>
<p class="small">This report contains application records only. Banking information is excluded.</p>
</body>
</html>
