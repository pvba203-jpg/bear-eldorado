<?php

require '../../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['email'], $data['password'], $data['version']) && !empty($data['email']) && !empty($data['password']) && !empty($data['version'])) {
    $email = $data['email'];
    $password = $data['password'];
    $version = $data['version'];
    
    if ($version !== $cur_version) {
        response('Phiên chơi không hợp lệ!');
        
        die();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        response('Email bạn nhập không hợp lệ!');
        
        die();
    }
    
    if (strlen($password) < 6) {
        response('Mật khẩu phải ít nhật 6 ký tự!');
        
        die();
    }
    
    $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `email` = '$email'");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Tài khoản này không tồn tại!');
        
        die();
    }
    
    $data = mysqli_fetch_assoc($query);
    
    if ($password !== $data['password']) {
        response('Mật khẩu tài khoản sai!');
        
        die();
    }
    
    $q = mysqli_query($conn, "SELECT * FROM `blacklist` WHERE `user_id` = '".$data['id']."'");
    
    if (mysqli_num_rows($q) > 0) {
        $r = mysqli_fetch_assoc($q);
        
        response('Tài khoản của bạn đã bị khóa! Lý do: '.$r['reason']);
        
        die();
    }
    
    $session = create_id();
    
    $command = "UPDATE `users` SET `session` = '$session' WHERE `email` = '$email'";
    
    mysqli_query($conn, $command);
    
    response_auth($session);
    
    
} else {
    response('Vui lòng điền đầy đủ thông tin!');
    
    // response('Phiên bản test.', 1);
}