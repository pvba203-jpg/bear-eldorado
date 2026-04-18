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
    
    $item_list = [];
    
    $q_ = mysqli_query($conn, "SELECT * FROM `items` WHERE `owner` = '".$user['user_id']."'");
    
    if (mysqli_num_rows($q_) > 0) {
        while ($r = mysqli_fetch_assoc($q_)) {
            $item_list[] = [
                'id' => intval($r['id']),
                'charactor_id' => intval($r['charactor_id']),
                'locked' => intval($r['locked']),
                'option' => intval($r['item_option']),
                'position' => intval($r['position']),
                'socket_index' => intval($r['socket_index']),
                'sub_option' => intval($r['sub_option']),
                'sub_option_type' => $r['sub_option_type']
            ];
        }
    }
    
    echo json_encode([
        'success' => 1,
        'data' => $item_list
    ]);
    
    
} else {
    response('Invalid request');
}