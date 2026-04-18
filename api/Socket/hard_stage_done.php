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
            'medal' => 'T',
            'jewel' => 0
        ]);
        
        die();
    }
    
    $stages = stages_as_array($user['stage_data']);
    
    $cur_medal = $stages[$stage - 1];
    
    if ($cur_medal == 'X' || $cur_medal == 'T') {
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
            'medal' => 'T',
            'jewel' => 0
        ]);
        
        die();
    }
    
    $goldwin = gold_stage_win($stage);
    
    $goldwin = $goldwin * 2;
    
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
    
    $user_receive_exp = receive_exp_user($stage) * 2;
    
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
    
    if (intval($user['hard_mode_stage']) <= $stage) {
        $hard_mode_stage = intval($user['hard_mode_stage']) + 1;
    } else {
        $hard_mode_stage = intval($user['hard_mode_stage']);
    }
    
    $hard_mode_data = stages_as_array($user['hard_mode_data']);
    
    $jewel = 0;
    
    if ($stage % 20 == 0 && intval($user['hard_mode_stage']) > $stage) {
        $ty_le = rand(0, 1);
        
        $cal = hard_mode_cal($stage);
        
        if ($hard_mode_data[$cal] != 1 && $ty_le == 1) {
            $hard_mode_data[$cal] = 1;
            
            $jewel = 1;
        }
    }
    
    if (intval($stage) % 5 == 0) {
        if ($jewel != 1) {
            if (intval($user['hard_mode_stage']) > $stage) {
                $gift_type = 'CHAR';
                $gift_value = 0;
            } else {
                // $rand_items = $base_items[rand(0, count($base_items) - 1)];
                $arr_keys = array_keys($base_items);
                $rand_keys = $arr_keys[rand(0, count($arr_keys) - 1)];
                $rand_items = $base_items[$rand_keys];
                $list_items = $rand_items['f'];
                $rand_list = $list_items[rand(0, count($list_items) - 1)];
                
                file_put_contents("test.txt", json_encode($rand_items) . " ". json_encode($list_items));
                
                $result_item = $rand_list;
                
                $gift_type = 'ITEM';
                $gift_value = $result_item;
                
                send_mailbox_item($gift_value, "Thưởng vượt màn " . $stage. " Hard!", $user['id']);
            }
        } else {
            $gift_type = 'CHAR';
            $gift_value = 0;
        }
    }
    
    $hard_mode_dt = stages_as_data($hard_mode_data);
    
    $q = mysqli_query($conn, "UPDATE `users` SET `level` = '$next_user_level', `exp` = '$next_user_exp', `hard_mode_stage` = '$hard_mode_stage', `hard_mode_data` = '$hard_mode_dt' WHERE `id` = '".$user['id']."'");
    
    if ($ruby_receive) {
        $rr_ = intval($user['ruby']) + intval($ruby_receive);
        $q = mysqli_query($conn, "UPDATE `users` SET `ruby` = '".$rr_."' WHERE `id` = '".$user['id']."'");
    }
    
    if (!$q) {
        response('Invalid request');
        
        die();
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
        'jewel' => $jewel
    ]);
    
} else {
    response('Invalid request');
}