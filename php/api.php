<?php

header('Content-Type:application/json');
header('Access-Control-Allow-Origin:*');
header('Access-Control-Allow-Methods:GET,POST,PUT,DELETE');
header('Access-Control-Allow-Hearders:Content-Type');

include 'conexion.php';

$method=$_SERVER['REQUEST_METHOD'];
$input=json_encode(file_get_contents('php://input'),true);

switch($method){

    case 'GET':

        $stmt= $pdo->query("SELECT * FROM task ORDER BY created_at DESC");
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'POST':

        $stmt= $pdo->prepare("INSERT INTO task (title,descripcion) VALUES (?,?)");
        $stmt->execute([$input['title'],$input['description']]);
        echo json_encode(['success'=>true,'id'=>$pdo->lastInsertId()]);
        break;
    
    case 'PUT':

        $stmt= $pdo->prepare("UPDATE task SET completed=? WHERE id=?");
        $stmt->execute([$input['completed'],$input['id']]);
        echo json_encode(['success'=>true]);
        break;
    
    case 'DELETE':

        $stmt= $pdo->prepare("DELETE FROM task WHERE id=?");
        $stmt->execute([$input['id']]);
        echo json_encode(['success'=> true]);
        break


}
