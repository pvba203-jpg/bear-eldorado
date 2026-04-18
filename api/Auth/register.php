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
    
    if (mysqli_num_rows($query) > 0) {
        response('Tài khoản này đã tồn tại!');
        
        die();
    }
    
    // if (
    //     str_contains($email, 'busidol') || 
    //     str_contains($email, 'Busidol') || 
    //     str_contains($email, 'BUsidol') || 
    //     str_contains($email, 'BUsidol') ||
    //     str_contains($email, 'BUSidol') ||
    //     str_contains($email, 'BUSIdol') ||
    //     str_contains($email, 'BUSIDol') ||
    //     str_contains($email, 'BUSIDOl') ||
    //     str_contains($email, 'BUSIDOL') ||
    //     str_contains($email, 'busidoL')) {
    //     response('Contact me on Discord: @yunoincode.');
        
    //     die();
    // }
    
    // if (
    //     str_contains($password, 'busidol') || 
    //     str_contains($password, 'Busidol') || 
    //     str_contains($password, 'BUsidol') || 
    //     str_contains($password, 'BUsidol') ||
    //     str_contains($password, 'BUSidol') ||
    //     str_contains($password, 'BUSIdol') ||
    //     str_contains($password, 'BUSIDol') ||
    //     str_contains($password, 'BUSIDOl') ||
    //     str_contains($password, 'BUSIDOL') ||
    //     str_contains($email, 'busidoL')) {
    //     response('Contact me on Discord: @yunoincode.');
        
    //     die();
    // }
    
    $query = mysqli_query($conn, "SELECT * FROM `users`");
    
    $user_id = rand(100000, 999999);
    
    $session = create_id();
    
    $uid = create_uid($email);
    
    $mobile_pass = rand(100000, 999999);
    
    $char_base_id = $default_chars[rand(0, 7)];
    
    $search_user_id = mysqli_query($conn, "SELECT * FROM `users` WHERE `user_id` = '$user_id'");
    
    if (mysqli_num_rows($search_user_id) > 0) {
        response('Bấm nút đăng ký lại được hông =))');
        
        die();
    }
    
    $command = "
        INSERT INTO `users`(
            `user_id`, 
            `game_id`, 
            `email`,
            `password`,
            `point`,
            `gold`, 
            `ruby`, 
            `cloud_point`, 
            `bonus_point`, 
            `lang`, 
            `country`, 
            `bgm`, 
            `effect_sound`, 
            `hp_bar`, 
            `level`, 
            `exp`, 
            `max_score`, 
            `attendance_date`, 
            `attendance_num`, 
            `hard_mode_data`, 
            `hard_mode_stage`, 
            `gacha_time`, 
            `pvp_count`, 
            `username`, 
            `stage_data`, 
            `package_end`, 
            `upgrade_data`, 
            `quests`,
            `event_arr`, 
            `stage_245`, 
            `stage_250`, 
            `stage_255`, 
            `stage_260`, 
            `session`,
            `mobile_pass`,
            `reg_date`,
            `score_wave`,
            `items`,
            `reward_daily`,
            `daily_done`,
            `mailbox`,
            `free_name`,
            `evol`,
            `dungeon_ticket`) 
        VALUES (
            $user_id,
            '$uid',
            '$email',
            '$password',
            0,
            1000000000,
            10000,
            100,
            10000,
            3,
            'VN',
            1,
            1,
            0,
            1,
            0,
            0,
            '$time',
            0,
            '0,0,0,0,0,0,0,0,0,0',
            1,
            200,
            10,
            '".rand(0, 9999999)."',
            'T,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X',
            '$cur_date',
            '160:160:120:160:160:20:10:120:100',
            '".json_encode($quest_default)."',
            '[1, 1]',
            '{ \"count\": 0, \"max\": 0  }',
            '{ \"count\": 0, \"max\": 0  }',
            '{ \"count\": 0, \"max\": 0  }',
            '{ \"count\": 0, \"max\": 0  }',
            '$session',
            $mobile_pass,
            '$cur_date',
            '0,0',
            '[]',
            '".json_encode($daily_default)."',
            0,
            '',
            0,
            0,
            7)";
    
    $char = "INSERT INTO `chars`(`char_base_id`, `exp`, `max_level`, `level`, `position`, `locked`, `selected`, `star`, `owner`) VALUES ($char_base_id,0,20,1,0,0,1,1,$user_id)";
    
    $q1 = mysqli_query($conn, $command);
    
    if (!$q1) {
        response('MYSQL ERROR!'.mysqli_error($conn));
        
        die();
    }
    
    $q2 = mysqli_query($conn, $char);
    
    if (!$q2) {
        response('MYSQL ERROR!'.mysqli_error($conn));
        
        die();
    }
    
    response_auth($session);
} else {
    response('Vui lòng điền đầy đủ thông tin!');
    
    // response('Phiên bản test.', 1);
}