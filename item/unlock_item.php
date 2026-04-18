<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['item_id']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['item_id'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $after_item = intval($data['item_id']);
    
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
    
    $q_item = mysqli_query($conn, "SELECT * FROM `items` WHERE `id` = '$after_item' AND `owner` = '".$user['user_id']."'");
    
    if (mysqli_num_rows($q_item) > 0) {
        $after_item_data = mysqli_fetch_assoc($q_item);
        
        $q_lock_item = mysqli_query($conn, "UPDATE `items` SET `locked` = 0 WHERE `id` = '".$after_item_data['id']."'");
        
        if ($q_remove_item) {
            echo json_encode([
                'success' => 1,
                'msg' => 'ok'
            ]);
        } else {
            response('Đã xảy ra lỗi!');
        }
    } else {
        response('Item not found!');
    }
    
} else {
    response('Invalid request');
}