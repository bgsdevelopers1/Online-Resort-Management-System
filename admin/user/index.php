<?php
$meta = $conn->queryOne('SELECT id, firstname, lastname, username, avatar FROM users WHERE id = ? LIMIT 1', array((int) $_settings->userdata('id')));
if (!$meta) {
    $meta = array('id' => (int) $_settings->userdata('id'), 'firstname' => '', 'lastname' => '', 'username' => '', 'avatar' => '');
}
?>
<div class="card card-outline card-primary">
  <div class="card-body">
    <div class="container-fluid">
      <div id="msg"></div>
      <form action="" id="manage-user">
        <input type="hidden" name="id" value="<?= (int) $meta['id'] ?>">
        <div class="form-group">
          <label for="firstname">First Name</label>
          <input type="text" name="firstname" id="firstname" class="form-control" value="<?= esc($meta['firstname']) ?>" required>
        </div>
        <div class="form-group">
          <label for="lastname">Last Name</label>
          <input type="text" name="lastname" id="lastname" class="form-control" value="<?= esc($meta['lastname']) ?>" required>
        </div>
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" name="username" id="username" class="form-control" value="<?= esc($meta['username']) ?>" required autocomplete="off">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" class="form-control" value="" autocomplete="new-password">
          <small><i>Leave this blank if you don't want to change the password.</i></small>
        </div>
        <div class="form-group">
          <label for="avatarFile" class="control-label">Avatar</label>
          <div class="custom-file">
            <input type="file" class="custom-file-input" id="avatarFile" name="img" accept="image/png,image/jpeg,image/webp" onchange="displayImg(this,$(this))">
            <label class="custom-file-label" for="avatarFile">Choose file</label>
          </div>
        </div>
        <div class="form-group d-flex justify-content-center">
          <img src="<?= esc(validate_image($meta['avatar'])) ?>" alt="Avatar preview" id="cimg" class="img-fluid img-thumbnail">
        </div>
      </form>
    </div>
  </div>
  <div class="card-footer">
    <button class="btn btn-sm btn-primary" form="manage-user" type="submit">Update</button>
  </div>
</div>
<style>
  img#cimg {
    height: 15vh;
    width: 15vh;
    object-fit: cover;
    border-radius: 100%;
  }
</style>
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
  $('#manage-user').submit(function (e) {
    e.preventDefault();
    start_loader();
    $.ajax({
      url: _base_url_ + 'classes/Users.php?f=save',
      data: new FormData(this),
      cache: false,
      contentType: false,
      processData: false,
      method: 'POST',
      error: function () {
        $('#msg').html('<div class="alert alert-danger">An error occurred while updating your profile.</div>');
        end_loader();
      },
      success: function (resp) {
        resp = String(resp).trim();
        if (resp === '1') {
          location.reload();
        } else if (resp === '3') {
          $('#msg').html('<div class="alert alert-danger">Username already exists.</div>');
          end_loader();
        } else {
          $('#msg').html('<div class="alert alert-danger">Unable to update account details.</div>');
          end_loader();
        }
      }
    });
  });
</script>
