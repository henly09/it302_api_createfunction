<?php
require('../config/db_config_emp_sys.php');

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow requests from any origin

try {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT * FROM emp_table");
    $stmt->execute();
    
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' =>$employees
        ]);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>