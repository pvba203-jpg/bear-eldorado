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
    
    $get_list = mysqli_query($conn, "SELECT * FROM `users` ORDER BY `level` DESC, `exp` DESC");
    
    $d = [];
    
    $i = 0;
    
    while ($r = mysqli_fetch_assoc($get_list)) {
        $i++;
        
        $check_blacklist = mysqli_query($conn, "SELECT * FROM `blacklist` WHERE `user_id` = '".$r['id']."'");
        
        if ($i <= 50) {
            if (mysqli_num_rows($check_blacklist) <= 0) {
                $d[] = [
                    'username' => $r['username'],
                    'exp' => intval($r['exp']),
                    'level' => intval($r['level'])
                ];
            }
        }
        
        if ($r['username'] == $user['username']) {
            $u = $i;
        }
    }
    
    echo json_encode([
        'success' => 1,
        'rank' => $u,
        'data' => $d
    ]);
    
    
} else {
    response('Invalid request');
}