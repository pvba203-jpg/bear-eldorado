<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['name']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['name'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $name = $data['name'];
    
    if ($version !== $cur_version) {
        response('Phiên chơi không hợp lệ!');
        
        die();
    }
    
    $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Session invalid!');
        
        die();
    }
    
    if (strlen($name) < 6) {
        response('Tên tài khoản chỉ từ 6 đến 20 ký tự!');
        
        die();
    }
    
    if (strlen($name) > 20) {
        response('Tên tài khoản chỉ từ 6 đến 20 ký tự!');
        
        die();
    }
    
    $c = mysqli_query($conn, "SELECT * FROM `users` WHERE `username` = '$name'");
    
    if (mysqli_num_rows($c) > 0) {
        response('Tên tài khoản đã tồn tại!');
        
        die();
    }
    
    $user = mysqli_fetch_assoc($query);
    
    if ($user['free_name'] == 1) {
        $pay = 1;
    } else {
        $pay = 0;
    }
    
    if ($pay && $user['ruby'] < 100) {
        response('Không đủ ruby đâu bạn ei!');
        
        die();
    }
    
    if ($pay) {
        $cur_ruby = $user['ruby'] - 100;
        $query = mysqli_query($conn, "UPDATE `users` SET `ruby` = '$cur_ruby' WHERE `session` = '$auth_token'");
    } else {
        $query = mysqli_query($conn, "UPDATE `users` SET `free_name` = 1 WHERE `session` = '$auth_token'");
    }
    
    $query = mysqli_query($conn, "UPDATE `users` SET `username` = '$name' WHERE `session` = '$auth_token'");
    
    if ($query) {
        echo json_encode([
            'success' => 1,
            'ruby' => intval($user['ruby'])
        ]);
    } else {
        echo json_encode([
            'success' => 0,
            'msg' => 'Lỗi rồi cậu!'
        ]);
    }
    
} else {
    response('Invalid request');
}