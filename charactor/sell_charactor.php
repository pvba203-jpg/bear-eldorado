<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['char_id']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['char_id'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $char_id = $data['char_id'];
    
    $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Session invalid!');
        
        die();
    }
    
    $user = mysqli_fetch_assoc($query);
    
    $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `id` = '$char_id' AND `owner` = '".$user['user_id']."'");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Charactor not found!');
        
        die();
    }
    
    $char_data = mysqli_fetch_assoc($query);
    
    if (intval($char_data['locked']) == 0) {
        $char_cur_level = intval($char_data['level']);
        
        $char_star = intval($char_data['star']);
        
        $cal = cal_sell_char($char_cur_level, $char_star);
        
        $query = mysqli_query($conn, "DELETE FROM `chars` WHERE `id` = ".$char_data['id']);
        
        $yeye = intval($user['gold']) + $cal;
        
        $query_2 = mysqli_query($conn, "UPDATE `users` SET `gold` = ".$yeye." WHERE `id` = '".$user['id']."'");
        
        echo json_encode([ 'success' => 1, 'gold' => $cal ]);
    } else {
        response('Không thể bán nhân vật bị khóa');
    }
} else {
    response('Invalid request');
}