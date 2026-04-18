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
    
    // echo json_encode([
    //     'success' => 1,
    //     'data' => json_decode($user['reward_daily'])
    // ]);
    
    $d = [];
    
    $get_reward = mysqli_query($conn, "SELECT * FROM `mail` WHERE `user` = '".$user['id']."'");
    
    if (mysqli_num_rows($get_reward) > 0) {
        while ($r = mysqli_fetch_assoc($get_reward)) {
            if (strtotime(date('Y-m-d h:i:s')) <= strtotime($r['expired_at'])) {
                $d[] = [
                    'id' => intval($r['id']),
                    'description' => $r['description'],
                    'expired_at' => $r['expired_at'],
                    'created_at' => $r['created_at'],
                    'type' => $r['type'],
                    'value' => $r['value']
                ];
            }
        }
    }
    
    echo json_encode([
        'LIST' => $d,
        'RESULT' => intval(mysqli_num_rows($get_reward)),
        'success' => 1
    ]);
    
    
} else {
    response('Invalid request');
}