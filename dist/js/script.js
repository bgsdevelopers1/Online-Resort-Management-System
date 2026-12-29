function start_loader() {
    if (document.getElementById('preloader')) {
        return;
    }
    var el = document.createElement('div');
    el.id = 'preloader';
    el.innerHTML = '<div class="loader-holder"><div></div><div></div><div></div><div></div></div>';
    document.body.appendChild(el);
}

function end_loader() {
    var el = document.getElementById('preloader');
    if (!el) {
        return;
    }
    if (typeof jQuery !== 'undefined') {
        jQuery(el).fadeOut('fast', function () {
            if (el.parentNode) {
                el.parentNode.removeChild(el);
            }
        });
    } else if (el.parentNode) {
        el.parentNode.removeChild(el);
    }
}

// Pure vanilla JS safety net: ensure #preloader never stays stuck on screen
(function () {
    function hideStuckPreloader() {
        var el = document.getElementById('preloader');
        if (el && el.parentNode) {
            el.parentNode.removeChild(el);
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(hideStuckPreloader, 1500);
    });
    window.addEventListener('load', hideStuckPreloader);
    setTimeout(hideStuckPreloader, 5000);
})();

window.alert_toast = function ($msg, $bg, $pos) {
    $msg = $msg || '';
    $bg = $bg || 'success';
    var Toast = Swal.mixin({
        toast: true,
        position: $pos || 'top',
        showConfirmButton: false,
        timer: 4000
    });
    Toast.fire({
        icon: $bg,
        title: $msg
    });
};

$(document).ready(function () {
    // Admin login form
    $('#login-frm').submit(function (e) {
        e.preventDefault();
        var _frm = $(this);
        start_loader();
        $('.err_msg').remove();
        $.ajax({
            url: _base_url_ + 'classes/Login.php?f=login',
            method: 'POST',
            data: _frm.serialize(),
            dataType: 'json',
            error: function () {
                var _msg = "<div class='alert alert-danger text-white err_msg'><i class='fa fa-exclamation-triangle'></i> Unable to reach server. Please try again.</div>";
                _frm.prepend(_msg);
                end_loader();
            },
            success: function (resp) {
                if (resp && resp.status === 'success') {
                    location.replace(_base_url_ + 'admin/');
                    return;
                } else if (resp && resp.status === 'notverified') {
                    _frm.prepend("<div class='alert alert-danger text-white err_msg'><i class='fa fa-exclamation-triangle'></i> Your account is not yet verified.</div>");
                } else {
                    _frm.prepend("<div class='alert alert-danger text-white err_msg'><i class='fa fa-exclamation-triangle'></i> Incorrect username or password.</div>");
                }
                _frm.find('input').addClass('is-invalid');
                $('[name="username"]').focus();
                end_loader();
            }
        });
    });

    // System Info form
    $('#system-frm').submit(function (e) {
        e.preventDefault();
        start_loader();
        $('.err_msg').remove();
        $.ajax({
            url: _base_url_ + 'classes/SystemSettings.php?f=update_settings',
            data: new FormData(this),
            cache: false,
            contentType: false,
            processData: false,
            method: 'POST',
            error: function () {
                $('#msg').html('<div class="alert alert-danger err_msg">An error occurred while updating settings.</div>');
                end_loader();
            },
            success: function (resp) {
                if (String(resp).trim() === '1') {
                    location.reload();
                } else {
                    $('#msg').html('<div class="alert alert-danger err_msg">An error occurred while updating settings.</div>');
                    end_loader();
                }
            }
        });
    });
});
