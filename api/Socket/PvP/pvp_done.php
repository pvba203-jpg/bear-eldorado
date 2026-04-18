<?php
require '../../../Game.php';

header("Content-type: application/json");

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['result']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['result'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $result = intval($data['result']);
    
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
    
    if ($result == 2) {
        echo json_encode([
            'success' => 2,
            'chars' => $char_sel,
            'exp' => intval($user['exp']),
            'level' => intval($user['level']),
            'medal' => '\u0000',
            'score' => 0
        ]);
		
		die();
    }
    
    $goldwin = 300;
    
    $char_receive_exp = receive_exp_win(10);
    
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
    
    $user_receive_exp = receive_exp_user(10);
    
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
    
    $set_gold = intval($user['gold']) + $goldwin;
    
    $q = mysqli_query($conn, "UPDATE `users` SET `gold` = '$set_gold', `level` = '$next_user_level', `exp` = '$next_user_exp' WHERE `id` = '".$user['id']."'");
    
    if ($ruby_receive) {
        $rr_ = intval($user['ruby']) + intval($ruby_receive);
        $q = mysqli_query($conn, "UPDATE `users` SET `ruby` = '".$rr_."' WHERE `id` = '".$user['id']."'");
    }
    
    if (!$q) {
        response('Invalid request');
        
        die();
    }
    
    $score = 75;
    
    $get_user_pvp = mysqli_query($conn, "SELECT * FROM `pvp_ranking` WHERE `game_user_id` = '".$user['user_id']."'");
    
    $ok = false;
    
    if (mysqli_num_rows($get_user_pvp) > 0) {
        $user_pvp_r = mysqli_fetch_assoc($get_user_pvp);
        
        $cur_score = intval($user_pvp_r['score']);
        
        $next_score = $cur_score + $score;
        
        $update_pvp = mysqli_query($conn, "UPDATE `pvp_ranking` SET `score` = '$next_score' WHERE `game_user_id` = '".$user['user_id']."'");
        
        if ($update_pvp) {
            $ok = true;
        }
    } else {
        $cur_score = $score;
        
        $add_pvp = mysqli_query($conn, "INSERT INTO `pvp_ranking` SET `game_user_id` = '".$user['user_id']."', `score` = '$cur_score'");
        
        if ($add_pvp) {
            $ok = true;
            
            $next_score = $cur_score;
        }
    }
    
    if (!$ok) {
        response('Đã xảy ra lỗi!');
        
        die();
    }
    
    echo json_encode([
        'success' => 1,
        'goldwin' => $goldwin,
        'level' => intval($next_user_level),
        'exp' => intval($next_user_exp),
        'score' => $next_score,
        'medal' => '\u0000',
        'chars' => $char_sel,
        'pvp_count' => intval($user['pvp_count'])
    ]);
    
    
} else {
    response('Invalid request');
}