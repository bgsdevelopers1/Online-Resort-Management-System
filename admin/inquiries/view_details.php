<?php
require_once '../../config.php';
require_staff_auth(false);

$msg = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
    $msg = $conn->queryOne('SELECT * FROM message_list WHERE id = ? LIMIT 1', array($id));
    if ($msg && (int) $msg['status'] !== 1) {
        $conn->query('UPDATE message_list SET status = 1 WHERE id = ?', array($id));
    }
}
?>
<style>
  #uni_modal .modal-footer {
    display: none !important;
  }
</style>
<div class="container-fluid">
  <?php if (!$msg): ?>
    <div class="alert alert-warning">Inquiry not found.</div>
  <?php else: ?>
    <div class="row">
      <div class="col-md-12">
        <dl>
          <dt class="text-primary">Inquirer</dt>
          <dd class="pl-4"><?= esc($msg['fullname']) ?></dd>
          <dt class="text-primary">Email</dt>
          <dd class="pl-4"><?= esc($msg['email']) ?></dd>
          <dt class="text-primary">Contact #</dt>
          <dd class="pl-4"><?= esc($msg['contact']) ?></dd>
          <dt class="text-primary">Message</dt>
          <dd class="pl-4"><?= nl2br(esc($msg['message'])) ?></dd>
        </dl>
      </div>
    </div>
  <?php endif; ?>
  <div class="row">
    <div class="col-12 text-right">
      <button class="btn btn-flat btn-sm btn-dark" type="button" data-dismiss="modal"><i class="fa fa-times"></i> Close</button>
    </div>
  </div>
</div>
