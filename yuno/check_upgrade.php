<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['data']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['data'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $upgrade_data = $data['data'];
    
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
    
    $cur_upgrade_data = upgrade_data_as_array($user['upgrade_data']);
    
    for ($i = 1; $i < count($cur_upgrade_data) - 1; $i++) {
        $u = $cur_upgrade_data[$i - 1];
        
        if ($upgrade_data[$i] != $u) {
            echo json_encode([
                'success' => 1,
                'status' => 1
            ]);
            
            die();
        }
    }
    
    
    echo json_encode([
        'success' => 1,
        'status' => 0
    ]);
    
    
} else {
    response('Invalid request');
}