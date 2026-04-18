<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['data']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['data'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $character_data = $data['data'];
    
    if ($version !== $cur_version) {
        response('Phiên chơi không hợp lệ!');
        
        die();
    }
    
    $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Session invalid!');
        
        die();
    }
    
    $user = mysqli_fetch_assoc($query);
    
    $real_data = json_decode(file_get_contents('../data/chars.json'), true);
    
    if ($character_data !== $real_data) {
        echo json_encode([
            'success' => 1,
            'status' => 1
        ]);
    } else {
        echo json_encode([
            'success' => 1,
            'status' => 0
        ]);
    }
    
    
} else {
    response('Invalid request');
}