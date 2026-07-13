<?php

require('../config/db_config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // HTTP PROTOCOL POST REQUEST

    $customer_name = $_POST['customer_name'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $employee_name_text = $_POST['employee_name_text'];
    $employee_id = $_POST['employee_id'];

    try {
        $conn = getDBConnection();

        $stmt = $conn->prepare("INSERT INTO reservation (cust_name, check_in, check_out, emp_name, emp_id) 
                         VALUES (:cust_name, :check_in, :check_out, :emp_name, :emp_id)");

        // Bind the parameters and execute the statement
        $stmt->execute([
            ':cust_name' => $customer_name,
            ':check_in' => $checkin,
            ':check_out' => $checkout,
            ':emp_name' => $employee_name_text,
            ':emp_id' => $employee_id,
        ]);

        echo 'Date inserted successfully!';

        header('Location: index.php');

    } catch (PDOException $e) {
        echo $e->getMessage();
    }

} else {
    echo 'Invalid request method.';
}


?>