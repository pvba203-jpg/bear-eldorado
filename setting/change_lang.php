<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['lang']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['lang'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $lang = $data['lang'];
    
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
    
    $query = mysqli_query($conn, "UPDATE `users` SET `lang` = $lang WHERE `session` = '$auth_token'");
    
    if ($query) {
        echo json_encode([
            'success' => 1
        ]);
    } else {
        echo json_encode([
            'success' => 0,
            'msg' => 'Lỗi rồi cậu!'
        ]);
    }
    
} else {
    response('Invalid request');
}