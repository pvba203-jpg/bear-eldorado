<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['EVENT_TYPE']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['EVENT_TYPE'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $event_type = $data['EVENT_TYPE'];
    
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
    
    if ($event_type == 12 || $event_type == 8 || $event_type == 4 || $event_type == 999) {
        echo json_encode([
            'EVENT_TYPE' => 999,
            'STATE' => 'ok',
            'event_arr' => $event_arr,
            'is_subscribe' => 'no',
            'limited_package_buy_num' => '0,0,0,0',
            'limited_package_time' => '1678374000||1678892399'
        ]);
    }
    
} else {
    response('Invalid request');
}