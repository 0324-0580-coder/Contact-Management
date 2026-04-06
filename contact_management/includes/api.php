<?php
header('Content-Type: application/json');
require_once 'db_config.php';
require_once 'Contact.php';

$contact = new Contact($conn);
$response = [];

$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    switch($action) {
        case 'getAll':
            $response['data'] = $contact->getAll();
            $response['success'] = true;
            break;

        case 'search':
            $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
            $response['data'] = $contact->search($keyword);
            $response['success'] = true;
            break;

        case 'add':
            $name = isset($_POST['name']) ? $_POST['name'] : '';
            $email = isset($_POST['email']) ? $_POST['email'] : '';
            $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
            $address = isset($_POST['address']) ? $_POST['address'] : '';

            if (empty($name) || empty($email)) {
                throw new Exception("Name and Email are required");
            }

            if ($contact->add($name, $email, $phone, $address)) {
                $response['success'] = true;
                $response['message'] = "Contact added successfully";
            } else {
                throw new Exception("Error adding contact");
            }
            break;

        case 'getById':
            $id = isset($_GET['id']) ? $_GET['id'] : '';
            $response['data'] = $contact->getById($id);
            $response['success'] = true;
            break;

        case 'update':
            $id = isset($_POST['id']) ? $_POST['id'] : '';
            $name = isset($_POST['name']) ? $_POST['name'] : '';
            $email = isset($_POST['email']) ? $_POST['email'] : '';
            $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
            $address = isset($_POST['address']) ? $_POST['address'] : '';

            if (empty($name) || empty($email)) {
                throw new Exception("Name and Email are required");
            }

            if ($contact->update($id, $name, $email, $phone, $address)) {
                $response['success'] = true;
                $response['message'] = "Contact updated successfully";
            } else {
                throw new Exception("Error updating contact");
            }
            break;

        case 'delete':
            $id = isset($_GET['id']) ? $_GET['id'] : '';
            if ($contact->delete($id)) {
                $response['success'] = true;
                $response['message'] = "Contact deleted successfully";
            } else {
                throw new Exception("Error deleting contact");
            }
            break;

        default:
            throw new Exception("Invalid action");
    }
} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>