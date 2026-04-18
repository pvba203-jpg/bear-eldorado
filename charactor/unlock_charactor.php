<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['char_id']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['char_id'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $char_id = $data['char_id'];
    
    if ($version !== $cur_version) {
        response('Phiên chơi không hợp lệ!');
        
        die();
    }
    
    $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Session invalid!');
        
        die();
    }
    
    $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `id` = $char_id AND `locked` = 1");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Can\'t unlock your char!');
        
        die();
    }
    
    mysqli_query($conn, "UPDATE `chars` SET `locked` = 0 WHERE `id` = '$char_id'");
    
    echo json_encode([
        'success' => 1
    ]);
} else {
    response('Invalid request');
}