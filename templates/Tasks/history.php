<?php
if (!isset($eventHistory) || !is_array($eventHistory) || empty($eventHistory['data']['rows'])) {
    echo '<p>No history records found.</p>';
    exit;
}

$rows = $eventHistory['data']['rows'];
?>

<div class="card card-primary card-outline">
    <div class="card-header d-flex flex-column flex-md-row">
        <h2 class="card-title">
            <!-- -->
        </h2>
    </div>
    <!-- /.card-header -->
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead class="">
                <tr>
                    <th>ID</th>
                    <th>Event</th>
                    <th>Status</th>
                    <th>Hostname</th>
                    <th>Start Time</th>
                    <th>Elapsed (s)</th>
                    <th>CPU Avg</th>
                    <th>Memory (MB)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars($row['event_title'] ?? $row['event']); ?></td>
                    <td>
                        <span class="badge <?php echo $row['code'] == 0 ? 'bg-success' : 'bg-danger'; ?>">
                            <?php echo $row['code'] == 0 ? 'Success' : 'Failed'; ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($row['hostname']); ?></td>
                    <td><?php echo date('Y-m-d H:i:s', intval($row['time_start'])); ?></td>
                    <td><?php echo number_format($row['elapsed'], 2); ?></td>
                    <td><?php echo isset($row['cpu']) ? number_format($row['cpu']['total'] / $row['cpu']['count'], 2) . '%' : '-'; ?></td>
                    <td><?php echo isset($row['mem']) ? number_format($row['mem']['current'] / 1024 / 1024, 2) : '-'; ?></td>
                    <td>                        
                        <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#logModal" onclick="viewLog('<?php echo htmlspecialchars($row['id']); ?>')">
                            <i class="fas fa-file-alt"></i> Log
                        </button>                        
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<div>

<!-- Log Modal -->
<div class="modal fade" id="logModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Event Log</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="logContent">
                <p>Loading...</p>
            </div>
        </div>
    </div>
</div>

<script>
function viewLog(jobId) {
    document.getElementById('logContent').innerHTML = '<p>Loading log for job ' + jobId + '...</p>';
    // Fetch log content via AJAX here
}
</script>