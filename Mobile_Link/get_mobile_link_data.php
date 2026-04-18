<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['HOST_ID'], $data['PW'], $data['USER_NAME'], $data['auth_token'], $data['version']) 
    && !empty($data['HOST_ID']) && !empty($data['PW']) && !empty($data['USER_NAME']) && !empty($data['auth_token']) && !empty($data['version'])) {
    $host_id = $data['HOST_ID'];
    $passwd = $data['PW'];
    $username = $data['USER_NAME'];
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
    
    if ($username !== $user['username']) {
        response('Username invalid!');
        
        die();
    }
    
    echo json_encode(
        [
            'success' => 1,
            'data' => [
                'email' => $user['email'],
                'password' => $user['mobile_pass']
            ]
        ]
    );
    
    
} else {
    response('Invalid request');
}

// echo json_encode([ 'status' => 1,  ])