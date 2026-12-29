<style>
  .car-cover {
    width: 10em;
  }
  .car-item .col-auto {
    max-width: calc(100% - 12em) !important;
  }
  .car-item:hover {
    transform: translate(0, -4px);
    background: #a5a5a521;
  }
  .banner-img-holder {
    height: 25vh !important;
    width: 100%;
    overflow: hidden;
  }
  .banner-img {
    object-fit: scale-down;
    height: 100%;
    width: 100%;
    transition: transform .3s ease-in;
  }
  .car-item:hover .banner-img {
    transform: scale(1.3);
  }
  .welcome-content img {
    margin: .5em;
    max-width: 100%;
    height: auto;
  }
</style>
<?php
$welcomeContent = $_settings->info('welcome_content');
if ($welcomeContent === false || trim((string) $welcomeContent) === '') {
    $welcomeContent = is_file(base_app . 'welcome.html') ? file_get_contents(base_app . 'welcome.html') : '';
}
?>
<div class="col-lg-12 py-5">
  <div class="container-fluid">
    <div class="card card-outline card-dark shadow rounded-0">
      <div class="card-body rounded-0">
        <div class="container-fluid">
          <h3 class="text-center">Welcome</h3>
          <hr>
          <div class="welcome-content">
            <?= sanitize_rich_html($welcomeContent) ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
