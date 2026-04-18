<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['char_id'], $data['chars']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['char_id']) && !empty($data['chars'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $char_id = $data['char_id'];
    $chars = $data['chars'];
    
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
    
    $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `id` = '$char_id' AND `owner` = '".$user['user_id']."'");
    
    if (mysqli_num_rows($query) <= 0) {
        response('Charactor not found!');
        
        die();
    }
    
    $char_data = mysqli_fetch_assoc($query);
    
    // if ($char_data['level'] === $char_data['max_level']) {
    //     response('Max level!');
        
    //     die();
    // }
    
    $char_cur_level = intval($char_data['level']);
    $char_max_level = intval($char_data['max_level']);
    
    $num_chars_up = count($chars);
    
    if ($num_chars_up < 1) {
        response('Số char phải ít nhất là 1');
        
        die();
    }
    
    if ($num_chars_up > 4) {
        response('Limit char = 4');
        
        die();
    }
    
    $char_up_data = [];
    
    $char_array = [-1, 0, 0, 0, 0];
    
    for ($i = 0; $i < $num_chars_up; $i++) {
        $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `id` = '".$chars[$i]."' AND `owner` = '".$user['user_id']."'");
        
        if (mysqli_num_rows($query) <= 0) {
            response('Char '.$num_chars_up[$i].' not found!');
            
            die();
        } else {
            $i_data = mysqli_fetch_assoc($query);
            
            $char_up_data[] = [
                'id' => $i_data['id'],
                'char_base_id' => intval($i_data['char_base_id']),
                'level' => intval($i_data['level']),
                'max_level' => intval($i_data['max_level']),
                'exp' => intval($i_data['exp']),
                'position' => intval($i_data['position']),
                'locked' => intval($i_data['locked']),
                'selected' => intval($i_data['selected']),
                'star' => intval($i_data['star']),
                'owner' => intval($i_data['owner'])
            ];
            
            if (intval($i_data['selected']) == 1) {
                response('Có một nhân vật đã được ra trận!');
                
                die();
            }
            
            if (intval($i_data['locked']) == 1) {
                response('Có một nhân vật đang bị khóa!');
                
                die();
            }
            
            $char_array[$i + 1] = intval($i_data['position']); 
        }
    }
    
    $ex_ = 0;
    
    for ($i = 0; $i < count($char_up_data); $i++) {
        $ex_ += cal_moreup_exp($char_up_data[$i]['star'], $char_up_data[$i]['level']);
    }
    
    
    $cal = cal_level_char([
        'before_cur_level' => intval($char_data['level']),
        'before_max_level' => intval($char_data['max_level']),
        'exp' => intval($ex_)
    ], intval($char_data['position']), $user['user_id'], $char_array);
    
    for ($i = 0; $i < count($char_up_data); $i++) {
        $gold = get_need_gold_for_levelup($char_data['star'], $char_up_data[$i]['star'], $char_data['level'], $char_up_data[$i]['level']);
        
        $query = mysqli_query($conn, "DELETE FROM `chars` WHERE `id` = '".$char_up_data[$i]['id']."'");
    }
    
    if (intval($user['gold']) < $gold) {
        response('Không đủ gold!');
        
        die();
    }
    
    $query = mysqli_query($conn, "UPDATE `chars` SET `level` = '".$cal['after_cur_level']."', `max_level` = '".$cal['after_max_level']."', `exp` = '".$cal['after_exp']."' WHERE `id` = '".$char_data['id']."'");
    
    $query_2 = mysqli_query($conn, "UPDATE `users` SET `gold` = '".intval($user['gold'] - $gold)."' WHERE `id` = '".$user['id']."'");
    
    if ($query && $query_2) {
        echo json_encode([
            'success' => 1,
            'data' => [
                'id' => intval($char_data['id']),
                'char_base_id' => intval($char_data['char_base_id']),
                'value' => intval($char_data['char_base_id']),
                'level' => intval($cal['after_cur_level']),
                'max_level' => intval($cal['after_max_level']),
                'exp' => intval($cal['after_exp']),
                'position' => intval($char_data['position']),
                'locked' => intval($char_data['locked']),
                'selected' => intval($char_data['selected']),
                'star' => intval($char_data['star'])
            ],
            'gold' => intval($user['gold'] - $gold)
        ]);
    }
    
    
    // echo json_encode([
    //     'test' => $char_up_data
    // ]);
    
    
} else {
    response('Invalid request');
}
