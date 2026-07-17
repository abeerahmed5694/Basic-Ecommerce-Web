<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

// Mark as read if ID provided
if (isset($_GET['read'])) {
    $id = intval($_GET['read']);
    $conn->query("UPDATE contacts SET is_read = 1 WHERE id = $id");
}

$contacts = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Contact Messages</h2>
</div>

<?php showFlash(); ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Sender Name</th>
                        <th>Contact info</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($contacts->num_rows > 0): ?>
                        <?php while($c = $contacts->fetch_assoc()): ?>
                        <tr class="<?php echo $c['is_read'] ? '' : 'table-light fw-bold'; ?>">
                            <td>#MSG-<?php echo $c['id']; ?></td>
                            <td><?php echo $c['name']; ?></td>
                            <td>
                                <div><?php echo $c['phone']; ?></div>
                                <small class="text-muted"><?php echo $c['email']; ?></small>
                            </td>
                            <td><?php echo $c['subject']; ?></td>
                            <td class="small text-muted"><?php echo date('d M, Y H:i', strtotime($c['created_at'])); ?></td>
                            <td>
                                <?php if($c['is_read']): ?>
                                    <span class="badge bg-light text-muted">Read</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">New</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#msgModal<?php echo $c['id']; ?>" onclick="if(!<?php echo $c['is_read']; ?>) window.location.href='contacts.php?read=<?php echo $c['id']; ?>'">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <!-- Modal -->
                                <div class="modal fade fw-normal" id="msgModal<?php echo $c['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content text-start">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title fw-bold">Message Details #MSG-<?php echo $c['id']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-sm-4 fw-bold">From:</div>
                                                    <div class="col-sm-8"><?php echo $c['name']; ?></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-4 fw-bold">Phone:</div>
                                                    <div class="col-sm-8"><?php echo $c['phone']; ?></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-4 fw-bold">Email:</div>
                                                    <div class="col-sm-8"><?php echo $c['email']; ?></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-sm-4 fw-bold">Subject:</div>
                                                    <div class="col-sm-8"><?php echo !empty($c['subject']) ? $c['subject'] : '(No Subject)'; ?></div>
                                                </div>
                                                <hr>
                                                <h6 class="fw-bold mb-3">Message Content:</h6>
                                                <p class="mb-0 bg-light p-3 rounded"><?php echo nl2br($c['message']); ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-5">No messages found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
