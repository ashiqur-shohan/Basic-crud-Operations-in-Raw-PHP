<?php 
require('db.php');

// Check if the request is a DELETE request
$isDeleteRequest = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'DELETE' && isset($_POST['id']);


if($isDeleteRequest){
    $id = $_POST['id'];

    // Prepare SQL Statement
    $deleteSQL = 'DELETE FROM user WHERE id = :id';
    $stmt = $pdo->prepare($deleteSQL);
    $params = ['id'=> $id];
    $stmt->execute($params);

    // Redirect after successful deletion
    header('Location: ./listing.php');
    exit();
}