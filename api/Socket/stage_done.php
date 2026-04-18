<?php

error_reporting(0);

require '../../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['stage'], $data['result']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['stage']) && !empty($data['result'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $stage = intval($data['stage']);
    $result = $data['result'];
    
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
    
    $char_sel = [];
    
    $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `owner` = '".$user['user_id']."' AND `selected` = 1");
    
    while($chars = mysqli_fetch_assoc($query)) {
        $char_sel[] = [
            'id' => intval($chars['id']),
            'level' => intval($chars['level']),
            'exp' => intval($chars['exp']),
            'max_level' => intval($chars['max_level']),
            'star' => intval($chars['star']),
            'base_id' => intval($chars['char_base_id'])
        ];
    }
    
    if (intval($data['result']) == 2) {
        echo json_encode([
            'success' => 2,
            'score' => 0,
            'goldwin' => 0,
            'level' => intval($user['level']),
            'exp' => intval($user['exp']),
            'gift' => [
                'type' => 'CHAR',
                'value' => 0
            ],
            'chars' => $char_sel,
            'medal' => 'T'
        ]);
        
        die();
    }
    
    $stages = stages_as_array($user['stage_data']);
    
    $cur_medal = $stages[$stage - 1];
    
    $medal_list = check_medal($cur_medal);
    
    if (!$medal_list) {
        $next_medal = 'A';
    } else {
        $generate_medal = generate_medal();
        
        $next_medal = $cur_medal;
        
        if (in_array($generate_medal, $medal_list)) {
            $next_medal = $generate_medal;
        }
    }
    
    if ($stages[$stage + 1] == 'X') {
        $stages[$stage] = 'T';
    }
    
    $stages[$stage - 1] = $next_medal;
    
    $goldwin = gold_stage_win($stage);
    
    $char_receive_exp = receive_exp_win($stage);
    
    file_put_contents('debug.txt', count($char_sel));
    
    for ($i = 0; $i <= count($char_sel) - 1; $i++) {
        $a = $i + 1;
        
        $cal = cal_level_char([
            'before_cur_level' => $char_sel[$i]['level'],
            'before_max_level' => $char_sel[$i]['max_level'],
            'exp' => intval($char_receive_exp)
        ], $a, $user['user_id'], [], [
            'star' => $char_sel[$i]['star'],
            'max_level' => $char_sel[$i]['max_level'],
            'char_base_id' => $char_sel[$i]['base_id'],
            'exp' => $char_sel[$i]['exp']
        ]);
        
        $next_level_char = $cal['after_cur_level'];
        
        $next_exp_char = $cal['after_exp'];
        
        $char_id = $char_sel[$i]['id'];
        
        $q = mysqli_query($conn, "UPDATE `chars` SET `level` = '$next_level_char', `exp` = '$next_exp_char' WHERE `id` = '$char_id'");
        
        if ($q) {
            $char_sel[$i]['level'] = $next_level_char;
            
            $char_sel[$i]['exp'] = $next_exp_char;
        } else {
            response('Invalid request');
            
            die();
        }
    }
    
    $cur_user_level = intval($user['level']);
    
    $level_max_exp = get_level_max_exp($cur_user_level);
    
    $user_receive_exp = receive_exp_user($stage);
    
    $cur_user_exp = intval($user['exp']);
    
    $next_user_exp = $cur_user_exp + $user_receive_exp;
    
    $cal_user_exp = $level_max_exp - $next_user_exp;
    
    $ruby_receive = false;
    
    if ($cal_user_exp <= 0) {
        // level up =))
        
        $next_user_level = $cur_user_level + 1;
        
        $next_user_exp = abs($cal_user_exp);
        
        if ($next_user_level % 5 == 0) {
            $ruby_receive = 5;
        } else {
            $ruby_receive = 2;
        }
    } else {
        $next_user_level = $cur_user_level;
    }
    
    $map_data = stages_as_data($stages);
    
    $set_gold = intval($user['gold']) + $goldwin;
    
    $q = mysqli_query($conn, "UPDATE `users` SET `gold` = '$set_gold', `level` = '$next_user_level', `exp` = '$next_user_exp', `stage_data` = '$map_data' WHERE `id` = '".$user['id']."'");
    
    if ($ruby_receive) {
        $rr_ = intval($user['ruby']) + intval($ruby_receive);
        $q = mysqli_query($conn, "UPDATE `users` SET `ruby` = '".$rr_."' WHERE `id` = '".$user['id']."'");
    }
    
    if (!$q) {
        response('Invalid request');
        
        die();
    }
    
    if ($stage % 5 == 0) {
        if ($stage <= 200) {
            $gift_type = 'CHAR';
            
            if ($cur_medal == 'T') {
                $char_win = generate_char_stage($stage, $user['id']);
            } else {
                $char_win = false;
            }
            
            $gift_value = 0;
            
            if ($char_win) {
                $gift_value = $char_win['char_base_id'];
            }
        } else {
            $gift_type = 'ITEM';
            
            $arr_keys = array_keys($base_items);
            $rand_keys = $arr_keys[rand(0, count($arr_keys) - 1)];
            $rand_items = $base_items[$rand_keys];
            $list_items = $rand_items['c'];
            $rand_list = $list_items[rand(0, count($list_items) - 1)];
            
            $result_item = $rand_list;
            
            $gift_value = $result_item;
            
            send_mailbox_item($gift_value, "Thưởng vượt stage " . $stage. "!", $user['id']);
        }
    }
    
    echo json_encode([
        'success' => 1,
        'score' => 0,
        'goldwin' => $goldwin,
        'level' => intval($next_user_level),
        'exp' => intval($next_user_exp),
        'gift' => [
            'type' => $gift_type,
            'value' => $gift_value
        ],
        'chars' => $char_sel,
        'medal' => $next_medal
    ]);
    
} else {
    response('Invalid request');
}