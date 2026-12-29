<style>
  .activity-holder {
    width: 18vw;
    min-width: 140px;
    max-width: 220px;
    height: 160px;
  }
  .activity-img {
    object-fit: cover;
    object-position: center center;
    transition: transform .3s ease;
    width: 100%;
    height: 100%;
  }
  .activity-item:hover .activity-img {
    transform: scale(1.1);
  }
  a.activity-item.card.rounded-0.shadow.flex-row.text-decoration-none.text-dark {
    background: #8080801c;
  }
</style>
<div class="content py-5">
  <div class="row justify-content-center">
    <div class="col-md-12">
      <div class="card card-outline card-primary rounded-0 shadow">
        <div class="card-body">
          <div class="row row-cols-sm-1 row-cols-md-2 row-cols-xl-2 gx-2 py-3" id="activity-list">
            <?php
            $activitys = $conn->query('SELECT * FROM activity_list WHERE delete_flag = 0 AND status = 1 ORDER BY name ASC');
            if ($activitys && $activitys->num_rows > 0):
                while ($row = $activitys->fetch_assoc()):
                    $descText = trim(strip_tags(html_entity_decode((string) $row['description'], ENT_QUOTES, 'UTF-8')));
            ?>
              <div class="col mb-3">
                <a href="javascript:void(0)" data-id="<?= (int) $row['id'] ?>" class="activity-item card rounded-0 shadow flex-row text-decoration-none text-dark p-0 h-100">
                  <div class="col-auto p-0">
                    <div class="activity-holder overflow-hidden">
                      <img src="<?= esc(validate_image($row['image_path'])) ?>" class="img-top rounded-0 activity-img" alt="<?= esc($row['name']) ?> Image">
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="container-fluid p-1 m-0 h-100 d-flex flex-column justify-content-center">
                      <h3 class="text-navy mb-0"><b><?= esc($row['name']) ?></b></h3>
                      <div class="truncate-5"><?= esc($descText) ?></div>
                    </div>
                  </div>
                </a>
              </div>
            <?php
                endwhile;
            else:
            ?>
              <div class="col-12 text-center text-muted py-5">No activities available right now.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
  $(function () {
    $('.activity-item').click(function () {
      uni_modal('Activity Details', 'view_activity.php?id=' + encodeURIComponent($(this).attr('data-id')), 'mid-large');
    });
  });
</script>
