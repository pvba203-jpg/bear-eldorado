<?php

require '../../Game.php';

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
    
    $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `owner` = ".$user['user_id']." AND `selected` = 1 ORDER BY `position` ASC");
    
    $query_2 = mysqli_query($conn, "SELECT * FROM `chars` WHERE `owner` = ".$user['user_id']." AND `selected` = 0 ORDER BY `star` DESC, `char_base_id` DESC, `level` DESC");
    
    if (mysqli_num_rows($query) <= 0) {
        response('User has no chars!');
        
        die();
    }
    
    $chars = array();
    
    while ($row = mysqli_fetch_assoc($query)) {
        $chars[] = [
            'char_base_id' => intval($row['char_base_id']),
            'exp' => intval($row['exp']),
            'id' => intval($row['id']),
            'level' => intval($row['level']),
            'locked' => intval($row['locked']),
            'max_level' => intval($row['max_level']),
            'position' => intval($row['position']),
            'selected' => intval($row['selected']),
            'star' => intval($row['star']),
        ];
    }
    
    while ($row = mysqli_fetch_assoc($query_2)) {
        $chars[] = [
            'char_base_id' => intval($row['char_base_id']),
            'exp' => intval($row['exp']),
            'id' => intval($row['id']),
            'level' => intval($row['level']),
            'locked' => intval($row['locked']),
            'max_level' => intval($row['max_level']),
            'position' => intval($row['position']),
            'selected' => intval($row['selected']),
            'star' => intval($row['star']),
        ];
    }
    
    echo json_encode([
        'success' => 1,
        'data' => [
            'point' => intval($user['point']),
            'sumary' => [
                'id' => intval($user['id']),
                'user_id' => intval($user['user_id']),
                'game_id' => intval($user['game_id']),
                'gold' => intval($user['gold']),
                'ruby' => intval($user['ruby']),
                'cloud_point' => intval($user['cloud_point']),
                'bonus_point' => intval($user['bonus_point']),
                'lang' => intval($user['lang']),
                'country' => $user['country'],
                'bgm' => intval($user['bgm']),
                'effect_sound' => intval($user['effect_sound']),
                'hp_bar' => intval($user['hp_bar']),
                'level' => intval($user['level']),
                'exp' => intval($user['exp']),
                'max_score' => intval($user['max_score']),
                'attendance_date' => $user['attendance_date'],
                'attendance_num' => intval($user['attendance_num']),
                'hard_mode_data' => $user['hard_mode_data'],
                'hard_mode_stage' => intval($user['hard_mode_stage']),
                'gacha_time' => intval($user['gacha_time']),
                'pvp_count' => intval($user['pvp_count']),
                'username' => $user['username'],
                'stage_data' => $user['stage_data'],
                'package_end' => $user['package_end']
            ],
            'chars' => $chars,
            'stage_data' => $user['stage_data'],
            'USER_NAME' => $user['username'],
            'HOST_ID' => 'S1_'.$user['game_id'],
            'upgrade_data' => $user['upgrade_data'],
            'hard_mode_data' => $user['hard_mode_data'],
            "package_end" => 1,
            "event_arr" => json_decode($user['event_arr'], true),
            "stage_245" => json_decode($user['stage_245'], true),
            'stage_250' => json_decode($user['stage_250'], true),
            'stage_255' => json_decode($user['stage_255'], true),
            'stage_260' => json_decode($user['stage_260'], true)
        ]
    ]);
} else {
    response('Invalid request');
}