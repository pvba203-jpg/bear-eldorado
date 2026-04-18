<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['chars']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['chars'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $chars = $data['chars'];
    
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
    
    $amounts = count($chars);
    
    for ($i = 0; $i < $amounts; $i++) {
        $char_id = $chars[$i];
        
        mysqli_query($conn, "UPDATE `chars` SET `position` = $i WHERE `id` = '$char_id'");
    }
    
    echo json_encode([
        'success' => 1
    ]);
} else {
    response('Invalid request');
}