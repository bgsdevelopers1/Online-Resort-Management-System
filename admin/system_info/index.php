<?php
$welcomeContent = $_settings->info('welcome_content');
if ($welcomeContent === false || trim((string) $welcomeContent) === '') {
    $welcomeContent = is_file(base_app . 'welcome.html') ? file_get_contents(base_app . 'welcome.html') : '';
}
$aboutContent = $_settings->info('about_us_content');
if ($aboutContent === false || trim((string) $aboutContent) === '') {
    $aboutContent = is_file(base_app . 'about_us.html') ? file_get_contents(base_app . 'about_us.html') : '';
}
?>
<style>
  img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: scale-down;
    border-radius: 100%;
  }
  img#cimg2 {
    height: 45vh;
    width: 100%;
    object-fit: contain;
  }
</style>
<div class="col-lg-12">
  <div class="card card-outline card-dark rounded-0 shadow">
    <div class="card-header">
      <h5 class="card-title">System Information</h5>
    </div>
    <div class="card-body">
      <form action="" id="system-frm">
        <div id="msg" class="form-group"></div>
        <div class="form-group">
          <label for="name" class="control-label">System Name</label>
          <input type="text" class="form-control form-control-sm" name="name" id="name" value="<?= esc($_settings->info('name')) ?>" required>
        </div>
        <div class="form-group">
          <label for="short_name" class="control-label">System Short Name</label>
          <input type="text" class="form-control form-control-sm" name="short_name" id="short_name" value="<?= esc($_settings->info('short_name')) ?>" required>
        </div>
        <div class="form-group">
          <label for="welcome" class="control-label">Welcome Content</label>
          <textarea class="form-control form-control-sm summernote" name="content[welcome]" id="welcome"><?= esc($welcomeContent) ?></textarea>
        </div>
        <div class="form-group">
          <label for="about_us" class="control-label">About Us</label>
          <textarea class="form-control form-control-sm summernote" name="content[about_us]" id="about_us"><?= esc($aboutContent) ?></textarea>
        </div>
        <div class="form-group">
          <label for="logoFile" class="control-label">System Logo</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="logoFile" name="img" accept="image/png,image/jpeg,image/webp" onchange="displayImg(this,$(this))">
            <label class="custom-file-label" for="logoFile">Choose file</label>
          </div>
        </div>
        <div class="form-group d-flex justify-content-center">
          <img src="<?= esc(validate_image($_settings->info('logo'))) ?>" alt="Logo preview" id="cimg" class="img-fluid img-thumbnail">
        </div>
        <div class="form-group">
          <label for="coverFile" class="control-label">Cover</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="coverFile" name="cover" accept="image/png,image/jpeg,image/webp" onchange="displayImg2(this,$(this))">
            <label class="custom-file-label" for="coverFile">Choose file</label>
          </div>
        </div>
        <div class="form-group d-flex justify-content-center">
          <img src="<?= esc(validate_image($_settings->info('cover'))) ?>" alt="Cover preview" id="cimg2" class="img-fluid img-thumbnail bg-gradient-dark border-dark">
        </div>
        <fieldset>
          <legend>Other Information</legend>
          <div class="form-group">
            <label for="email" class="control-label">Email</label>
            <input type="email" class="form-control form-control-sm" name="email" id="email" value="<?= esc($_settings->info('email')) ?>">
          </div>
          <div class="form-group">
            <label for="contact" class="control-label">Contact #</label>
            <input type="text" class="form-control form-control-sm" name="contact" id="contact" value="<?= esc($_settings->info('contact')) ?>">
          </div>
          <div class="form-group">
            <label for="address" class="control-label">Office Address</label>
            <textarea rows="3" class="form-control form-control-sm" name="address" id="address" style="resize:none"><?= esc($_settings->info('address')) ?></textarea>
          </div>
        </fieldset>
      </form>
    </div>
    <div class="card-footer">
      <button class="btn btn-sm btn-primary" form="system-frm" type="submit">Update</button>
    </div>
  </div>
</div>
<script>
  function displayImg(input, _this) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        $('#cimg').attr('src', e.target.result);
        _this.siblings('.custom-file-label').text(input.files[0].name);
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
  function displayImg2(input, _this) {
    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function (e) {
        _this.siblings('.custom-file-label').text(input.files[0].name);
        $('#cimg2').attr('src', e.target.result);
      };
      reader.readAsDataURL(input.files[0]);
    }
  }
  $(document).ready(function () {
    $('.summernote').summernote({
      height: '40vh',
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'italic', 'underline', 'clear']],
        ['color', ['color']],
        ['para', ['ol', 'ul', 'paragraph']],
        ['table', ['table']],
        ['insert', ['link']],
        ['view', ['undo', 'redo', 'fullscreen', 'codeview']]
      ]
    });
  });
</script>
