<?php
require_once dirname(__DIR__) . '/config.php';

class Master extends DBConnection
{
    /** @var SystemSettings */
    private $settings;

    public function __construct()
    {
        global $_settings;
        $this->settings = $_settings;
        parent::__construct();
    }

    public function save_message()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid request method.'));
        }

        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0) {
            require_staff_auth(true);
        }

        $fullname = isset($_POST['fullname']) ? trim((string) $_POST['fullname']) : '';
        $contact = isset($_POST['contact']) ? trim((string) $_POST['contact']) : '';
        $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
        $message = isset($_POST['message']) ? trim((string) $_POST['message']) : '';

        if ($fullname === '' || $contact === '' || $email === '' || $message === '') {
            return json_encode(array('status' => 'failed', 'msg' => 'Please complete all required fields.'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return json_encode(array('status' => 'failed', 'msg' => 'Please enter a valid email address.'));
        }
        if (strlen($message) > 4000 || strlen($fullname) > 200 || strlen($contact) > 60) {
            return json_encode(array('status' => 'failed', 'msg' => 'Input exceeds allowed length.'));
        }

        if ($id === 0) {
            $save = $this->conn->query(
                'INSERT INTO message_list (fullname, contact, email, message, status) VALUES (?, ?, ?, ?, 0)',
                array($fullname, $contact, $email, $message)
            );
        } else {
            $status = isset($_POST['status']) && (int) $_POST['status'] === 1 ? 1 : 0;
            $save = $this->conn->query(
                'UPDATE message_list SET fullname = ?, contact = ?, email = ?, message = ?, status = ? WHERE id = ?',
                array($fullname, $contact, $email, $message, $status, $id)
            );
        }

        if ($save !== false) {
            $resp = array(
                'status' => 'success',
                'id' => $id > 0 ? $id : $this->conn->insert_id,
                'msg' => $id === 0 ? 'Your message has been sent successfully.' : 'Message details have been updated successfully.',
            );
            if ($id === 0) {
                $this->settings->set_flashdata('pop_msg', $resp['msg']);
            } else {
                $this->settings->set_flashdata('success', $resp['msg']);
            }
            return json_encode($resp);
        }

        return json_encode(array('status' => 'failed', 'msg' => 'Unable to save your message. Please try again.'));
    }

    public function delete_message()
    {
        require_staff_auth(true);
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid message ID.'));
        }
        $del = $this->conn->query('DELETE FROM message_list WHERE id = ?', array($id));
        if ($del !== false) {
            $this->settings->set_flashdata('success', 'Message has been deleted successfully.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'msg' => 'Unable to delete message.'));
    }

    public function save_room()
    {
        require_admin_auth(true);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid request method.'));
        }

        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
        $type = isset($_POST['type']) ? trim((string) $_POST['type']) : '';
        $price = isset($_POST['price']) && is_numeric($_POST['price']) ? (float) $_POST['price'] : -1;
        $status = isset($_POST['status']) && in_array((int) $_POST['status'], array(0, 1), true) ? (int) $_POST['status'] : 1;
        $rawDesc = isset($_POST['description']) ? (string) $_POST['description'] : '';
        $description = htmlentities(sanitize_rich_html($rawDesc), ENT_QUOTES, 'UTF-8');

        $allowedTypes = array('Single', 'Double', 'Family', 'Suite', 'Deluxe');
        if ($name === '' || !in_array($type, $allowedTypes, true) || $price < 0) {
            return json_encode(array('status' => 'failed', 'msg' => 'Please provide a valid room name, type, and non-negative price.'));
        }

        if ($id === 0) {
            $save = $this->conn->query(
                "INSERT INTO room_list (name, type, description, price, status, delete_flag, date_created) VALUES (?, ?, ?, ?, ?, 0, datetime('now'))",
                array($name, $type, $description, $price, $status)
            );
        } else {
            $save = $this->conn->query(
                "UPDATE room_list SET name = ?, type = ?, description = ?, price = ?, status = ?, date_updated = datetime('now') WHERE id = ?",
                array($name, $type, $description, $price, $status, $id)
            );
        }

        if ($save === false) {
            return json_encode(array('status' => 'failed', 'msg' => 'Unable to save room details.'));
        }

        $rid = $id > 0 ? $id : $this->conn->insert_id;
        $msg = $id === 0 ? 'Room has been successfully added.' : 'Room details have been updated successfully.';

        if (isset($_FILES['img']) && $_FILES['img']['error'] !== UPLOAD_ERR_NO_FILE) {
            $check = validate_uploaded_image($_FILES['img']);
            if (!$check['ok']) {
                $msg .= ' But image upload failed: ' . $check['error'];
            } else {
                $fname = 'uploads/rooms/' . $rid . '.png';
                if (save_resized_png($_FILES['img']['tmp_name'], $check['mime'], base_app . $fname, 600, 400)) {
                    $this->conn->query(
                        'UPDATE room_list SET image_path = ? WHERE id = ?',
                        array($fname . '?v=' . time(), $rid)
                    );
                } else {
                    $msg .= ' But image failed to save.';
                }
            }
        }

        $this->settings->set_flashdata('success', $msg);
        return json_encode(array('status' => 'success', 'id' => $rid, 'msg' => $msg));
    }

    public function delete_room()
    {
        require_admin_auth(true);
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid room ID.'));
        }
        $del = $this->conn->query("UPDATE room_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?", array($id));
        if ($del !== false) {
            $this->settings->set_flashdata('success', 'Room has been deleted successfully.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'msg' => 'Unable to delete room.'));
    }

    public function save_reservation()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid request method.'));
        }

        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id > 0) {
            require_staff_auth(true);
        }

        $roomId = isset($_POST['room_id']) && is_numeric($_POST['room_id']) ? (int) $_POST['room_id'] : 0;
        $checkIn = isset($_POST['check_in']) ? trim((string) $_POST['check_in']) : '';
        $checkOut = isset($_POST['check_out']) ? trim((string) $_POST['check_out']) : '';
        $fullname = isset($_POST['fullname']) ? trim((string) $_POST['fullname']) : '';
        $contact = isset($_POST['contact']) ? trim((string) $_POST['contact']) : '';
        $email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
        $address = isset($_POST['address']) ? trim((string) $_POST['address']) : '';

        if ($roomId <= 0 || $fullname === '' || $contact === '' || $email === '' || $address === '') {
            return json_encode(array('status' => 'failed', 'msg' => 'Please complete all required reservation fields.'));
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return json_encode(array('status' => 'failed', 'msg' => 'Please enter a valid email address.'));
        }
        if (!is_valid_date($checkIn) || !is_valid_date($checkOut)) {
            return json_encode(array('status' => 'failed', 'msg' => 'Please select valid check-in and check-out dates.'));
        }
        if ($checkOut <= $checkIn) {
            return json_encode(array('status' => 'failed', 'msg' => 'Check-out date must be after check-in date.'));
        }
        if ($id === 0 && $checkIn < date('Y-m-d')) {
            return json_encode(array('status' => 'failed', 'msg' => 'Check-in date cannot be in the past.'));
        }

        // Verify room exists & is active
        $room = $this->conn->queryOne(
            'SELECT id, name FROM room_list WHERE id = ? AND delete_flag = 0 AND status = 1 LIMIT 1',
            array($roomId)
        );
        if (!$room) {
            return json_encode(array('status' => 'failed', 'msg' => 'Selected room is not available.'));
        }

        // Check date overlap using half-open interval [check_in, check_out)
        if ($id > 0) {
            $conflict = $this->conn->queryOne(
                'SELECT id FROM reservation_list WHERE room_id = ? AND status IN (0, 1) AND check_in < ? AND check_out > ? AND id != ? LIMIT 1',
                array($roomId, $checkOut, $checkIn, $id)
            );
        } else {
            $conflict = $this->conn->queryOne(
                'SELECT id FROM reservation_list WHERE room_id = ? AND status IN (0, 1) AND check_in < ? AND check_out > ? LIMIT 1',
                array($roomId, $checkOut, $checkIn)
            );
        }
        if ($conflict) {
            return json_encode(array(
                'status' => 'failed',
                'msg' => 'Your selected dates overlap with an existing reservation for this room. Please choose different dates.',
            ));
        }

        if ($id === 0) {
            $prefix = date('Ym') . '-';
            $existing = $this->conn->queryAll(
                'SELECT code FROM reservation_list WHERE code LIKE ? ORDER BY code DESC LIMIT 1',
                array($prefix . '%')
            );
            $nextNum = 1;
            if (!empty($existing) && isset($existing[0]['code'])) {
                $parts = explode('-', (string) $existing[0]['code']);
                $lastSeq = isset($parts[1]) ? (int) $parts[1] : 0;
                $nextNum = $lastSeq + 1;
            }
            $code = $prefix . sprintf('%04d', $nextNum);
            // Guarantee uniqueness if concurrent insert happened
            for ($attempt = 0; $attempt < 10; $attempt++) {
                $dup = $this->conn->queryOne('SELECT id FROM reservation_list WHERE code = ? LIMIT 1', array($code));
                if (!$dup) {
                    break;
                }
                $nextNum++;
                $code = $prefix . sprintf('%04d', $nextNum);
            }

            $save = $this->conn->query(
                "INSERT INTO reservation_list (code, room_id, check_in, check_out, fullname, contact, email, address, status, date_created) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0, datetime('now'))",
                array($code, $roomId, $checkIn, $checkOut, $fullname, $contact, $email, $address)
            );
        } else {
            $code = '';
            $save = $this->conn->query(
                "UPDATE reservation_list SET room_id = ?, check_in = ?, check_out = ?, fullname = ?, contact = ?, email = ?, address = ?, date_updated = datetime('now') WHERE id = ?",
                array($roomId, $checkIn, $checkOut, $fullname, $contact, $email, $address, $id)
            );
        }

        if ($save !== false) {
            $rid = $id > 0 ? $id : $this->conn->insert_id;
            $msg = $id === 0
                ? 'Room Reservation submitted successfully! Your Reservation Code is ' . $code . '.'
                : 'Room Reservation details have been updated successfully.';
            $this->settings->set_flashdata('success', $msg);
            return json_encode(array('status' => 'success', 'id' => $rid, 'code' => $code, 'msg' => $msg));
        }

        return json_encode(array('status' => 'failed', 'msg' => 'Unable to submit reservation. Please try again.'));
    }

    public function delete_reservation()
    {
        require_staff_auth(true);
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid reservation ID.'));
        }
        $del = $this->conn->query('DELETE FROM reservation_list WHERE id = ?', array($id));
        if ($del !== false) {
            $this->settings->set_flashdata('success', 'Reservation details have been deleted successfully.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'msg' => 'Unable to delete reservation.'));
    }

    public function update_reservation_status()
    {
        require_staff_auth(true);
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        $status = isset($_POST['status']) && is_numeric($_POST['status']) ? (int) $_POST['status'] : -1;
        if ($id <= 0 || !in_array($status, array(0, 1, 2), true)) {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid reservation ID or status.'));
        }

        $upd = $this->conn->query(
            "UPDATE reservation_list SET status = ?, date_updated = datetime('now') WHERE id = ?",
            array($status, $id)
        );
        if ($upd !== false) {
            $this->settings->set_flashdata('success', 'Reservation status has been updated successfully.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'msg' => 'Unable to update reservation status.'));
    }

    public function save_activity()
    {
        require_staff_auth(true);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid request method.'));
        }

        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        $name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
        $status = isset($_POST['status']) && in_array((int) $_POST['status'], array(0, 1), true) ? (int) $_POST['status'] : 1;
        $rawDesc = isset($_POST['description']) ? (string) $_POST['description'] : '';
        $description = htmlentities(sanitize_rich_html($rawDesc), ENT_QUOTES, 'UTF-8');

        if ($name === '') {
            return json_encode(array('status' => 'failed', 'msg' => 'Activity name is required.'));
        }

        if ($id === 0) {
            $save = $this->conn->query(
                "INSERT INTO activity_list (name, description, status, delete_flag, date_created) VALUES (?, ?, ?, 0, datetime('now'))",
                array($name, $description, $status)
            );
        } else {
            $save = $this->conn->query(
                "UPDATE activity_list SET name = ?, description = ?, status = ?, date_updated = datetime('now') WHERE id = ?",
                array($name, $description, $status, $id)
            );
        }

        if ($save === false) {
            return json_encode(array('status' => 'failed', 'msg' => 'Unable to save activity details.'));
        }

        $rid = $id > 0 ? $id : $this->conn->insert_id;
        $msg = $id === 0 ? 'Activity has been successfully added.' : 'Activity details have been updated successfully.';

        if (isset($_FILES['img']) && $_FILES['img']['error'] !== UPLOAD_ERR_NO_FILE) {
            $check = validate_uploaded_image($_FILES['img']);
            if (!$check['ok']) {
                $msg .= ' But image upload failed: ' . $check['error'];
            } else {
                $fname = 'uploads/activitys/' . $rid . '.png';
                if (save_resized_png($_FILES['img']['tmp_name'], $check['mime'], base_app . $fname, 600, 400)) {
                    $this->conn->query(
                        'UPDATE activity_list SET image_path = ? WHERE id = ?',
                        array($fname . '?v=' . time(), $rid)
                    );
                } else {
                    $msg .= ' But image failed to save.';
                }
            }
        }

        $this->settings->set_flashdata('success', $msg);
        return json_encode(array('status' => 'success', 'id' => $rid, 'msg' => $msg));
    }

    public function delete_activity()
    {
        require_staff_auth(true);
        $id = isset($_POST['id']) && is_numeric($_POST['id']) ? (int) $_POST['id'] : 0;
        if ($id <= 0) {
            return json_encode(array('status' => 'failed', 'msg' => 'Invalid activity ID.'));
        }
        $del = $this->conn->query("UPDATE activity_list SET delete_flag = 1, date_updated = datetime('now') WHERE id = ?", array($id));
        if ($del !== false) {
            $this->settings->set_flashdata('success', 'Activity has been deleted successfully.');
            return json_encode(array('status' => 'success'));
        }
        return json_encode(array('status' => 'failed', 'msg' => 'Unable to delete activity.'));
    }
}

if (!headers_sent()) {
    header('Content-Type: application/json; charset=UTF-8');
}

$Master = new Master();
$action = isset($_GET['f']) ? strtolower(trim((string) $_GET['f'])) : 'none';

switch ($action) {
    case 'save_reservation':
        echo $Master->save_reservation();
        break;
    case 'delete_reservation':
        echo $Master->delete_reservation();
        break;
    case 'update_reservation_status':
        echo $Master->update_reservation_status();
        break;
    case 'save_message':
        echo $Master->save_message();
        break;
    case 'delete_message':
        echo $Master->delete_message();
        break;
    case 'save_room':
        echo $Master->save_room();
        break;
    case 'delete_room':
        echo $Master->delete_room();
        break;
    case 'save_activity':
        echo $Master->save_activity();
        break;
    case 'delete_activity':
        echo $Master->delete_activity();
        break;
    default:
        json_response(array('status' => 'failed', 'msg' => 'Unknown action.'), 404);
        break;
}
