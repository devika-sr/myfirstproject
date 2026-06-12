<?php
// Define API request context for error handling
define('API_REQUEST', true);

// Set header to JSON response
header('Content-Type: application/json; charset=utf-8');

// Include DB setup and connection
require_once __DIR__ . '/db.php';

// Helper to send json responses
function sendResponse($success, $message, $data = null) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Get raw JSON input if sent that way, otherwise fallback to $_POST / $_GET
$rawInput = json_decode(file_get_contents('php://input'), true) ?? [];
$requestData = array_merge($_GET, $_POST, $rawInput);

$action = $requestData['action'] ?? '';

// Basic Router
switch ($action) {
    case 'list':
        try {
            $search = trim($requestData['search'] ?? '');
            if ($search !== '') {
                // Prepared statement to search any of the 5 fields
                $stmt = $pdo->prepare("
                    SELECT * FROM `contacts` 
                    WHERE `name` LIKE :search1 
                       OR `house_name` LIKE :search2 
                       OR `address` LIKE :search3 
                       OR `place` LIKE :search4 
                       OR `phone_number` LIKE :search5 
                    ORDER BY `name` ASC
                ");
                $term = "%$search%";
                $stmt->execute([
                    'search1' => $term,
                    'search2' => $term,
                    'search3' => $term,
                    'search4' => $term,
                    'search5' => $term
                ]);
            } else {
                // Return all contacts ordered by name
                $stmt = $pdo->query("SELECT * FROM `contacts` ORDER BY `name` ASC");
            }
            
            $contacts = $stmt->fetchAll();
            sendResponse(true, 'Contacts retrieved successfully', $contacts);
        } catch (PDOException $e) {
            sendResponse(false, 'Failed to retrieve contacts: ' . $e->getMessage());
        }
        break;

    case 'create':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method. POST required.');
        }

        $name = trim($requestData['name'] ?? '');
        $house_name = trim($requestData['house_name'] ?? '');
        $address = trim($requestData['address'] ?? '');
        $place = trim($requestData['place'] ?? '');
        $phone_number = trim($requestData['phone_number'] ?? '');

        if (empty($name)) {
            sendResponse(false, 'Name is required.');
        }

        try {
            $stmt = $pdo->prepare("
                INSERT INTO `contacts` (`name`, `house_name`, `address`, `place`, `phone_number`) 
                VALUES (:name, :house_name, :address, :place, :phone_number)
            ");
            $stmt->execute([
                'name' => $name,
                'house_name' => $house_name !== '' ? $house_name : null,
                'address' => $address !== '' ? $address : null,
                'place' => $place !== '' ? $place : null,
                'phone_number' => $phone_number !== '' ? $phone_number : null
            ]);
            
            sendResponse(true, 'Contact created successfully', ['id' => $pdo->lastInsertId()]);
        } catch (PDOException $e) {
            sendResponse(false, 'Failed to save contact: ' . $e->getMessage());
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method. POST required.');
        }

        $id = intval($requestData['id'] ?? 0);
        $name = trim($requestData['name'] ?? '');
        $house_name = trim($requestData['house_name'] ?? '');
        $address = trim($requestData['address'] ?? '');
        $place = trim($requestData['place'] ?? '');
        $phone_number = trim($requestData['phone_number'] ?? '');

        if ($id <= 0) {
            sendResponse(false, 'Invalid contact ID.');
        }
        if (empty($name)) {
            sendResponse(false, 'Name is required.');
        }

        try {
            // Check if contact exists
            $checkStmt = $pdo->prepare("SELECT `id` FROM `contacts` WHERE `id` = :id");
            $checkStmt->execute(['id' => $id]);
            if (!$checkStmt->fetch()) {
                sendResponse(false, 'Contact not found.');
            }

            $stmt = $pdo->prepare("
                UPDATE `contacts` 
                SET `name` = :name, 
                    `house_name` = :house_name, 
                    `address` = :address, 
                    `place` = :place, 
                    `phone_number` = :phone_number 
                WHERE `id` = :id
            ");
            $stmt->execute([
                'name' => $name,
                'house_name' => $house_name !== '' ? $house_name : null,
                'address' => $address !== '' ? $address : null,
                'place' => $place !== '' ? $place : null,
                'phone_number' => $phone_number !== '' ? $phone_number : null,
                'id' => $id
            ]);

            sendResponse(true, 'Contact updated successfully');
        } catch (PDOException $e) {
            sendResponse(false, 'Failed to update contact: ' . $e->getMessage());
        }
        break;

    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            sendResponse(false, 'Invalid request method. POST required.');
        }

        $id = intval($requestData['id'] ?? 0);

        if ($id <= 0) {
            sendResponse(false, 'Invalid contact ID.');
        }

        try {
            $stmt = $pdo->prepare("DELETE FROM `contacts` WHERE `id` = :id");
            $stmt->execute(['id' => $id]);
            
            if ($stmt->rowCount() > 0) {
                sendResponse(true, 'Contact deleted successfully');
            } else {
                sendResponse(false, 'Contact not found or already deleted.');
            }
        } catch (PDOException $e) {
            sendResponse(false, 'Failed to delete contact: ' . $e->getMessage());
        }
        break;

    default:
        sendResponse(false, 'Action not specified or unsupported.');
        break;
}
?>
