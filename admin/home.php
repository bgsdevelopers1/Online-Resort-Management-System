<?php
$statsBatch = $conn->batch(array(
    array('sql' => 'SELECT COUNT(*) AS c FROM room_list WHERE delete_flag = 0 AND status = 1'),
    array('sql' => 'SELECT COUNT(*) AS c FROM room_list WHERE delete_flag = 0 AND status = 0'),
    array('sql' => 'SELECT COUNT(*) AS c FROM reservation_list WHERE status = 0'),
    array('sql' => 'SELECT COUNT(*) AS c FROM reservation_list WHERE status = 1'),
    array('sql' => 'SELECT COUNT(*) AS c FROM reservation_list WHERE status = 2'),
    array('sql' => 'SELECT COUNT(*) AS c FROM activity_list WHERE delete_flag = 0 AND status = 1'),
    array('sql' => 'SELECT COUNT(*) AS c FROM activity_list WHERE delete_flag = 0 AND status = 0'),
    array('sql' => 'SELECT COUNT(*) AS c FROM message_list WHERE status = 0'),
));
$getCount = function ($idx) use ($statsBatch) {
    if (!is_array($statsBatch) || !isset($statsBatch[$idx])) {
        return 0;
    }
    $row = $statsBatch[$idx]->fetch_assoc();
    return $row && isset($row['c']) ? (int) $row['c'] : 0;
};
?>
<h1>Welcome to <?= esc($_settings->info('name')) ?> - Admin Panel</h1>
<hr class="border-info">
<div class="row">
  <div class="col-12 col-sm-6 col-md-6 col-lg-3">
    <div class="info-box bg-gradient-light shadow">
      <span class="info-box-icon bg-gradient-warning elevation-1"><i class="fas fa-bed"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Active Rooms</span>
        <span class="info-box-number text-right"><?= $getCount(0) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-6 col-lg-3">
    <div class="info-box bg-gradient-light shadow">
      <span class="info-box-icon bg-gradient-maroon elevation-1"><i class="fas fa-bed"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Inactive Rooms</span>
        <span class="info-box-number text-right"><?= $getCount(1) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-6 col-lg-3">
    <div class="info-box bg-gradient-light shadow">
      <span class="info-box-icon bg-gradient-secondary elevation-1"><i class="fas fa-table"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Pending Reservations</span>
        <span class="info-box-number text-right"><?= $getCount(2) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-6 col-lg-3">
    <div class="info-box bg-gradient-light shadow">
      <span class="info-box-icon bg-gradient-primary elevation-1"><i class="fas fa-table"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Confirmed Reservations</span>
        <span class="info-box-number text-right"><?= $getCount(3) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-6 col-lg-3">
    <div class="info-box bg-gradient-light shadow">
      <span class="info-box-icon bg-gradient-danger elevation-1"><i class="fas fa-table"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Cancelled Reservations</span>
        <span class="info-box-number text-right"><?= $getCount(4) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-6 col-lg-3">
    <div class="info-box bg-gradient-light shadow">
      <span class="info-box-icon bg-gradient-success elevation-1"><i class="fas fa-swimmer"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Active Activities</span>
        <span class="info-box-number text-right"><?= $getCount(5) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-6 col-lg-3">
    <div class="info-box bg-gradient-light shadow">
      <span class="info-box-icon bg-gradient-danger elevation-1"><i class="fas fa-swimmer"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Inactive Activities</span>
        <span class="info-box-number text-right"><?= $getCount(6) ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-6 col-lg-3">
    <div class="info-box bg-gradient-light shadow">
      <span class="info-box-icon bg-gradient-teal elevation-1"><i class="fas fa-question-circle"></i></span>
      <div class="info-box-content">
        <span class="info-box-text">Unread Inquiries</span>
        <span class="info-box-number text-right"><?= $getCount(7) ?></span>
      </div>
    </div>
  </div>
</div>
<hr>
