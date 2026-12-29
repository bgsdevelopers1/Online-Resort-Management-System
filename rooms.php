<?php
$from = isset($_GET['from']) && is_valid_date((string) $_GET['from']) ? (string) $_GET['from'] : '';
$to = isset($_GET['to']) && is_valid_date((string) $_GET['to']) ? (string) $_GET['to'] : '';
$search = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

$sql = 'SELECT * FROM room_list WHERE delete_flag = 0 AND status = 1';
$params = array();

if ($search !== '') {
    $sql .= ' AND (name LIKE ? OR type LIKE ? OR description LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($from !== '' && $to !== '' && $to > $from) {
    $sql .= ' AND id NOT IN (SELECT room_id FROM reservation_list WHERE status IN (0, 1) AND check_in < ? AND check_out > ?)';
    $params[] = $to;
    $params[] = $from;
}

$sql .= ' ORDER BY name ASC';
$rooms = $conn->query($sql, $params);
?>
<style>
  .room-holder {
    width: 20vw;
    min-width: 160px;
    max-width: 280px;
  }
  .room-img {
    object-fit: cover;
    object-position: center center;
    transition: transform .3s ease;
    width: 100%;
    height: 170px;
  }
  .room-item:hover .room-img {
    transform: scale(1.1);
  }
</style>
<div class="content py-5">
  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="card card-outline card-primary rounded-0 shadow mb-3">
        <div class="card-body py-3">
          <form action="./" method="get" class="row align-items-end">
            <input type="hidden" name="page" value="rooms">
            <div class="col-md-4 form-group mb-md-0">
              <label class="text-muted small mb-1">Search Room / Type</label>
              <input type="text" name="q" value="<?= esc($search) ?>" class="form-control form-control-sm rounded-0" placeholder="e.g. Single, Double, Suite">
            </div>
            <div class="col-md-3 form-group mb-md-0">
              <label class="text-muted small mb-1">Check-in</label>
              <input type="date" name="from" value="<?= esc($from) ?>" min="<?= esc(date('Y-m-d')) ?>" class="form-control form-control-sm rounded-0">
            </div>
            <div class="col-md-3 form-group mb-md-0">
              <label class="text-muted small mb-1">Check-out</label>
              <input type="date" name="to" value="<?= esc($to) ?>" min="<?= esc(date('Y-m-d', strtotime('+1 day'))) ?>" class="form-control form-control-sm rounded-0">
            </div>
            <div class="col-md-2 form-group mb-0 d-flex">
              <button type="submit" class="btn btn-primary btn-sm btn-flat flex-grow-1 mr-1"><i class="fa fa-search"></i> Filter</button>
              <a href="./?page=rooms" class="btn btn-default btn-sm btn-flat border" title="Reset"><i class="fa fa-undo"></i></a>
            </div>
          </form>
        </div>
      </div>

      <div class="card card-outline card-primary rounded-0 shadow">
        <div class="card-body">
          <div class="list-group" id="room-list">
            <?php if ($rooms && $rooms->num_rows > 0): ?>
              <?php while ($row = $rooms->fetch_assoc()):
                  $descText = trim(strip_tags(html_entity_decode((string) $row['description'], ENT_QUOTES, 'UTF-8')));
              ?>
                <a href="./?page=view_room&id=<?= (int) $row['id'] ?>" class="text-decoration-none text-dark room-item list-group-item list-group-item-action">
                  <div class="d-flex flex-column flex-md-row align-items-top">
                    <div class="col-auto pl-0 mb-2 mb-md-0">
                      <div class="room-holder overflow-hidden">
                        <img src="<?= esc(validate_image($row['image_path'])) ?>" class="img-thumbnail rounded-0 room-img" alt="<?= esc($row['name']) ?> Image">
                      </div>
                    </div>
                    <div class="col-auto flex-grow-1 flex-shrink-1">
                      <h3 class="text-navy mb-0"><b><?= esc($row['name']) ?></b></h3>
                      <div class="text-muted"><span class="mr-3"><i class="fa fa-bed"></i></span><?= esc($row['type']) ?></div>
                      <div class="truncate-5"><?= esc($descText) ?></div>
                      <h4 class="text-success mt-2"><small><span class="text-muted mr-2"><i class="fa fa-tag"></i></span></small><?= number_format((float) $row['price'], 2) ?>/<small>day</small></h4>
                    </div>
                  </div>
                </a>
              <?php endwhile; ?>
            <?php else: ?>
              <div class="text-center text-muted py-5">
                <i class="fa fa-bed fa-2x mb-2"></i>
                <p class="mb-0">No rooms matched your search or selected dates.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
