<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['before_item'], $data['after_item'], $data['char_id']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['after_item']) && !empty($data['char_id'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $before_item = intval($data['before_item']);
    $after_item = intval($data['after_item']);
    $char_id = intval($data['char_id']);
    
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
    
    $q_char = mysqli_query($conn, "SELECT * FROM `chars` WHERE `id` = '$char_id' AND `owner` = '".$user['user_id']."'");
    
    $q_item = mysqli_query($conn, "SELECT * FROM `items` WHERE `id` = '$after_item' AND `owner` = '".$user['user_id']."'");
    
    if (mysqli_num_rows($q_char) > 0 && mysqli_num_rows($q_item) > 0) {
        $character_data = mysqli_fetch_assoc($q_char);
        $after_item_data = mysqli_fetch_assoc($q_item);
        
        $before_item_is = false;
        
        if ($before_item != 0) {
            $q_before_item = mysqli_query($conn, "SELECT * FROM `items` WHERE `id` = '$before_item' AND `charactor_id` = '$char_id' AND `owner` = '".$user['user_id']."'");
            
            if (mysqli_num_rows($q_before_item) > 0) {
                $before_item_data = mysqli_fetch_assoc($q_before_item);
                $before_item_is = true;
            }
        }
        
        if ($after_item_data['socket_index'] == 1 || $after_item_data['charactor_id'] != 0) {
            response('Vật phẩm đã được trang bị ở nhân vật khác!');
            
            die();
        }
        
        if ($before_item_is) {
            $q_remove_before_item = mysqli_query($conn, "UPDATE `items` SET `socket_index` = 0, `charactor_id` = 0 WHERE `id` = '".$before_item_data['id']."'");
        } else {
            $q_remove_before_item = true;
        }
        
        $q_add_item = mysqli_query($conn, "UPDATE `items` SET `socket_index` = 1, `charactor_id` = $char_id WHERE `id` = '".$after_item_data['id']."'");
        
        if ($q_add_item && $q_remove_before_item) {
            echo json_encode([
                'success' => 1,
                'msg' => 'ok'
            ]);
        } else {
            response('Đã xảy ra lỗi!');
        }
    } else {
        response('Char/Item not found!');
    }
    
} else {
    response('Invalid request');
}