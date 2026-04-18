<?php

require '../../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['char_id'], $data['new_position']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['char_id']) && !empty($data['new_position'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $char_id = intval($data['char_id']);
    $position = intval($data['new_position']);
    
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
    
    $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `id` = $char_id AND `owner` = ".$user['user_id']."");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Nhân vật không tồn tại!');
        
        die();
    }
    
    $char_info = mysqli_fetch_assoc($query);
    
    $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `owner` = '".$user['user_id']."' AND `selected` = 1");
    
    if (mysqli_num_rows($query) <= 1) {
        response('Cần ít nhất 1 nhân vật ra trận!');
        
        die();
    }
    
    $qr = mysqli_query($conn, "UPDATE `chars` SET `position` = $position, `selected` = 0 WHERE `id` = $char_id AND `owner` = ".$user['user_id']."");
    
    if ($qr) {
        echo json_encode(['success' => 1]);
    } else {
        echo json_encode(['success' => 0]);
    }
    
} else {
    response('Invalid request');
}