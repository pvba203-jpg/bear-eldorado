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
    
    $chars_data = json_decode(file_get_contents('../data/chars.json'), true);
    
    $char_base_id = intval($char_data['char_base_id']);
    
    $char_name = $chars_data[$char_base_id]['name'];
    
    if (str_contains($char_name, 'Ace')) {
        $char_alias = $char_evol['Ace'];
    } else if (str_contains($char_name, 'Echo')) {
        $char_alias = $char_evol['Echo'];
    } else if (str_contains($char_name, 'Smartie')) {
        $char_alias = $char_evol['Smartie'];
    } else if (str_contains($char_name, 'Khan')) {
        $char_alias = $char_evol['Khan'];
    } else if (str_contains($char_name, 'Lucy')) {
        $char_alias = $char_evol['Lucy'];
    } else if (str_contains($char_name, 'Bebee')) {
        $char_alias = $char_evol['Bebee'];
    } else if (str_contains($char_name, 'Ruby')) {
        $char_alias = $char_evol['Ruby'];
    } else if (str_contains($char_name, 'Goldman')) {
        $char_alias = $char_evol['Goldman'];
    } else if (str_contains($char_name, 'Gingerman')) {
        $char_alias = $char_evol['Gingerman'];
    } else if (str_contains($char_name, 'Bensi')) {
        $char_alias = $char_evol['Bensi'];
    } else if (str_contains($char_name, 'Jey')) {
        $char_alias = $char_evol['Jey'];
    } else if (str_contains($char_name, 'Koo')) {
        $char_alias = $char_evol['Koo'];
    }
    
    file_put_contents('debug.txt', intval($char_data['star']));
    
    $current_star = intval($char_data['star']);
    
    if ($current_star == 8) {
        response('Nhân vật không thể tiến hóa thêm!');
        
        die();
    }
    
    $max_level_based = star_based_max_level($current_star);
    
    if (intval($char_data['level']) != $max_level_based) {
        response('Nhân vật chưa thể tiến hóa!');
        
        die();
    }
    
    $next_star = $current_star + 1;
    
    $evol_char_id = intval($char_alias[$next_star]);
    
    $evol_max_level = intval($chars_data[$evol_char_id]['max_level']);
    
    if ($next_star != 8) {
        $evol_gold = intval($user['gold']) - cal_evol_gold($next_star);
        
        if ($evol_gold < 0) {
            response('Không đủ gold!');
            
            die();
        }
        
        $evol_cloud = intval($user['cloud_point']);
    } else {
        $evol_gold = intval($user['gold']);
        
        $evol_cloud = intval($user['cloud_point']) - 100;
        
        if ($evol_cloud < 0) {
            response('Không đủ cloud!');
            
            die();
        }
    }
    
    // for ($i = 1; $i < count($chars_data) - 1; $i++) {
        
    // }
    
    $query = mysqli_query($conn, "UPDATE `chars` SET `char_base_id` = '$evol_char_id', `star` = '$next_star', `max_level` = '$evol_max_level', `level` = 1, `exp` = 0 WHERE `id` = '".$char_data['id']."' AND `owner` = '".$user['user_id']."'");
    
    
    $query_2 = mysqli_query($conn, "UPDATE `users` SET `gold` = '".$evol_gold."', `cloud_point` = '".$evol_cloud."' WHERE `id` = '".$user['id']."'");
    
    if ($query) {
        echo json_encode([
            'success' => 1,
            'char_base_id' => $evol_char_id,
            'gold' => $evol_gold,
            'cloud_point' => $evol_cloud
        ]);
    } else {
        response('Invalid request');
    }
    
} else {
    response('Invalid request');
}