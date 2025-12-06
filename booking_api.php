<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

class BookingAPI {
    private $dbFile = 'bookings.json';
    private $bookings = [];

    public function __construct() {
        $this->loadBookings();
    }

    private function loadBookings() {
        if (file_exists($this->dbFile)) {
            $json = file_get_contents($this->dbFile);
            $this->bookings = json_decode($json, true) ?: [];
        }
    }

    private function saveBookings() {
        file_put_contents($this->dbFile, json_encode($this->bookings, JSON_PRETTY_PRINT));
    }

    public function getBookings() {
        return $this->bookings;
    }

    public function getBooking($id) {
        foreach ($this->bookings as $booking) {
            if ($booking['id'] == $id) {
                return $booking;
            }
        }
        return null;
    }

    public function createBooking($data) {
        $data['id'] = uniqid('booking_', true);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['status'] = 'pending';

        $this->bookings[] = $data;
        $this->saveBookings();

        return $data;
    }

    public function updateBooking($id, $data) {
        foreach ($this->bookings as $key => $booking) {
            if ($booking['id'] == $id) {
                $data['id'] = $id;
                $data['created_at'] = $booking['created_at'];
                $data['updated_at'] = date('Y-m-d H:i:s');
                $this->bookings[$key] = $data;
                $this->saveBookings();

                return $data;
            }
        }
        return null;
    }

    public function deleteBooking($id) {
        foreach ($this->bookings as $key => $booking) {
            if ($booking['id'] == $id) {
                unset($this->bookings[$key]);
                $this->bookings = array_values($this->bookings);
                $this->saveBookings();

                return true;
            }
        }
        return false;
    }

    public function searchBookings($query) {
        if (empty($query)) {
            return $this->bookings;
        }

        $results = [];
        $query = strtolower($query);

        foreach ($this->bookings as $booking) {
            if (
                strpos(strtolower($booking['owner_name']), $query) !== false ||
                strpos(strtolower($booking['pet_name']), $query) !== false ||
                strpos(strtolower($booking['service']), $query) !== false ||
                strpos(strtolower($booking['pet_type']), $query) !== false ||
                strpos($booking['booking_date'], $query) !== false
            ) {
                $results[] = $booking;
            }
        }

        return $results;
    }
}

$api = new BookingAPI();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($method) {
        case 'GET':
            if ($action === 'get' && isset($_GET['id'])) {
                $booking = $api->getBooking($_GET['id']);
                if ($booking) {
                    echo json_encode(['success' => true, 'data' => $booking]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Booking tidak ditemukan']);
                }
            } elseif ($action === 'search' && isset($_GET['q'])) {
                $bookings = $api->searchBookings($_GET['q']);
                echo json_encode(['success' => true, 'data' => $bookings]);
            } else {
                $bookings = $api->getBookings();
                // Sort by date descending
                usort($bookings, function($a, $b) {
                    return strcmp($b['booking_date'] . ' ' . $b['booking_time'], $a['booking_date'] . ' ' . $a['booking_time']);
                });
                echo json_encode(['success' => true, 'data' => $bookings]);
            }
            break;

        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);

            if (empty($input['owner_name']) || empty($input['owner_phone']) ||
                empty($input['pet_name']) || empty($input['pet_type']) ||
                empty($input['service']) || empty($input['booking_date']) ||
                empty($input['booking_time'])) {

                echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi!']);
                break;
            }

            // Validate date
            $bookingDateTime = $input['booking_date'] . ' ' . $input['booking_time'];
            $minDateTime = date('Y-m-d H:i', strtotime('+1 hour'));

            if (strtotime($bookingDateTime) < strtotime($minDateTime)) {
                echo json_encode(['success' => false, 'message' => 'Booking minimal 1 jam dari sekarang!']);
                break;
            }

            $booking = $api->createBooking($input);
            echo json_encode(['success' => true, 'data' => $booking, 'message' => 'Booking berhasil dibuat!']);
            break;

        case 'PUT':
            $input = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? '';

            if (empty($id)) {
                echo json_encode(['success' => false, 'message' => 'ID booking diperlukan!']);
                break;
            }

            $booking = $api->updateBooking($id, $input);
            if ($booking) {
                echo json_encode(['success' => true, 'data' => $booking, 'message' => 'Booking berhasil diupdate!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Booking tidak ditemukan!']);
            }
            break;

        case 'DELETE':
            $id = $_GET['id'] ?? '';

            if (empty($id)) {
                echo json_encode(['success' => false, 'message' => 'ID booking diperlukan!']);
                break;
            }

            if ($api->deleteBooking($id)) {
                echo json_encode(['success' => true, 'message' => 'Booking berhasil dihapus!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Booking tidak ditemukan!']);
            }
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Method tidak valid!']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>