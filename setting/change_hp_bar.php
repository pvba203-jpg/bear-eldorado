<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version']) && !empty($data['auth_token']) && !empty($data['version'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    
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
    
    if ($user['hp_bar'] == 1) {
        $hp_bar = 0;
    } else {
        $hp_bar = 1;
    }
    
    $query = mysqli_query($conn, "UPDATE `users` SET `hp_bar` = $hp_bar WHERE `session` = '$auth_token'");
    
    if ($query) {
        echo json_encode([
            'success' => 1
        ]);
    } else {
        echo json_encode([
            'success' => 0
        ]);
    }
    
} else {
    response('Invalid request');
}