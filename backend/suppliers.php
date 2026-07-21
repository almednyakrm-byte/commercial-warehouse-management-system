<?php
// Import database connection file
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Initialize database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET requests
if ($method == 'GET') {
    // Validate and sanitize input
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if id is provided
    if ($id) {
        // SQL query to select supplier by id
        $stmt = $pdo->prepare('SELECT * FROM suppliers WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        // Fetch result
        $supplier = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Check if supplier exists
        if ($supplier) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($supplier);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Supplier not found']);
        }
    } else {
        // SQL query to select all suppliers
        $stmt = $pdo->prepare('SELECT * FROM suppliers');
        $stmt->execute();
        
        // Fetch results
        $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($suppliers);
    }
}

// Handle POST requests
if ($method == 'POST') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }
    
    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'] ?? null, FILTER_VALIDATE_EMAIL);
    $phone = filter_var($input['phone'] ?? null, FILTER_SANITIZE_STRING);
    
    // Check if input is valid
    if (!$name || !$email || !$phone) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // SQL query to insert supplier
    $stmt = $pdo->prepare('INSERT INTO suppliers (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Supplier created successfully']);
}

// Handle PUT requests
if ($method == 'PUT') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }
    
    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($input['name'] ?? null, FILTER_SANITIZE_STRING);
    $email = filter_var($input['email'] ?? null, FILTER_VALIDATE_EMAIL);
    $phone = filter_var($input['phone'] ?? null, FILTER_SANITIZE_STRING);
    
    // Check if input is valid
    if (!$id || !$name || !$email || !$phone) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // SQL query to update supplier
    $stmt = $pdo->prepare('UPDATE suppliers SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Supplier updated successfully']);
}

// Handle DELETE requests
if ($method == 'DELETE') {
    // Check if user is admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden access']);
        exit;
    }
    
    // Get input data
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate and sanitize input
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if input is valid
    if (!$id) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    
    // SQL query to delete supplier
    $stmt = $pdo->prepare('DELETE FROM suppliers WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Supplier deleted successfully']);
}