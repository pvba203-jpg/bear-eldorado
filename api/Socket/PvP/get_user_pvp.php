<?php

require '../../../Game.php';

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
    
    if (intval($user['pvp_count']) > 0) {
        $pvp_count = intval($user['pvp_count']) - 1;
        
        $cal_gold = intval($user['gold']);
    } else {
        $pvp_count = 0;
        
        if (intval($user['gold']) > 5000) {
            $cal_gold = intval($user['gold']) - 5000;
        } else {
            die();
        }
    }
    
    $siuuu = mysqli_query($conn, "UPDATE `users` SET `pvp_count` = '$pvp_count', `gold` = '$cal_gold' WHERE `id` = '".$user['id']."'");
    
    if (intval($user['level']) < 20) {
        $range = [ 'min' => 10, 'max' => 25 ];
    } else if (intval($user['level']) < 30) {
        $range = [ 'min' => 20, 'max' => 35 ];
    } else if (intval($user['level']) < 50) {
        $range = [ 'min' => 30, 'max' => 60 ];
    } else if (intval($user['level']) < 80) {
        $range = [ 'min' => 60, 'max' => 100 ];
    } else {
        $range = [ 'min' => 60, 'max' => 160 ];
    }
    
    $min = $range['min'];
    
    $max = $range['max'];
    
    $q_pvp_user = mysqli_query($conn, "SELECT * FROM `users` WHERE `level` >= $min AND `level` <= $max");
    
    $list_players = [];
    
    if (mysqli_num_rows($q_pvp_user) > 0) {
        while ($r = mysqli_fetch_assoc($q_pvp_user)) {
            $list_chars = [];
            
            $sel_chars = mysqli_query($conn, "SELECT * FROM `chars` WHERE `owner` = '".$r['user_id']."' AND `selected` = 1");
            
            while ($c = mysqli_fetch_assoc($sel_chars)) {
                $list_chars[] = [
                    intval($c['char_base_id']),
                    intval($c['level']),
                    intval($c['max_level']),
                    0,
                    0
                ];
            }
            
            $list_players[] = [
                'username' => $r['username'],
                'level' => intval($r['level']),
                'selected_chars' => $list_chars,
                'upgrade_data' => $r['upgrade_data'],
                'medals' => $r['stage_data']
            ];
        }
        
        $player_result = $list_players[rand(0, count($list_players) - 1)];
        
        if ($player_result !== null) {
            $username = $player_result['username'];
            $level = $player_result['level'];
            $selected = $player_result['selected_chars'];
            $upgrade = $player_result['upgrade_data'];
            $medals = $player_result['medals'];
            
            $player = "";
            
            $player .= $username; $player .= "||";
            $player .= $level; $player .= "||";
            
            for ($i = 0; $i < count($selected) - 1; $i++) {
                $player .= implode(':', $selected[$i]);
                
                if ($i != count($selected) - 1) {
                    $player .= ",";
                }
            }
            
            $player .= "||";
            $player .= $upgrade; $player .= "||";
            $player .= $medals; $player .= "||||";
        } else {
            $player = "Admin||1||1:1:1:0:0||1:1:1:1:1:20:10:120:100||T,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X||||";
        }
    } else {
        $player = "Admin||1||1:1:1:0:0||1:1:1:1:1:20:10:120:100||T,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X,X||||";
    }
    
    echo json_encode([
        'success' => 1,
        'data' => $player
    ]);
    
    
} else {
    response('Invalid request');
}