<?php

require '../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['item_id'], $data['items']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['item_id']) && !empty($data['items'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $item_id = $data['item_id'];
    $items = $data['items'];
    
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
    
    $i_find = mysqli_query($conn, "SELECT * FROM `items` WHERE `id` = '".$item_id."'  AND `owner` = '".$user['user_id']."'");
    
    if (mysqli_num_rows($i_find) <= 0) {
        response('Item ' .$item_id. ' not found!');
        
        die();
    }
    
    $i_result = mysqli_fetch_assoc($i_find);
    
    if ($i_result['socket_index'] == 1) {
        response('Gỡ item xuống đê!');
        
        die();
    }
    
    if ($i_result['locked'] == 1) {
        response('Bỏ khóa item đê!');
        
        die();
    }
    
    $list_item_up = [];
    
    if (count($items) != 3) {
        response('Con mẹ đéo đủ!');
        
        die();
    }
    
    $d_item_info = json_decode(file_get_contents('../data/items.json'), true);
    
    $option = intval($i_result['item_option']);
    
    $d_item_result = $d_item_info[$option];
    
    if ($d_item_result === null) {
        response('Type of Item undefined');
        
        die();
    }
    
    $item_type = $d_item_result['type'];
    
    $item_grade = $d_item_result['grade'];
    
    $get_gold = get_item_upgrade_gold($item_grade);
    
    if (intval($user['gold']) < $get_gold) {
        response('Không đủ vàng!');
        
        die();
    }
    
    for ($i = 0; $i <= count($items) - 1; $i++) {
        $find = mysqli_query($conn, "SELECT * FROM `items` WHERE `id` = '".$items[$i]."' AND `owner` = '".$user['user_id']."'");
        
        if (mysqli_num_rows($find) > 0) {
            $i_item = mysqli_fetch_assoc($find);
            
            if ($i_item['socket_index'] == 1) {
                response('Gỡ item xuống đê!');
                
                die();
            }
            
            if ($i_item['locked'] == 1) {
                response('Bỏ khóa item đê!');
                
                die();
            }
            
            $g_item_option = $i_item['item_option'];
            
            $g_item_info = $d_item_info[$g_item_option];
            
            if ($g_item_info['type'] != $item_type || $g_item_info['grade'] != $item_grade) {
                response('Sai item rồi!');
                
                die();
            }
            
            $delete_item = mysqli_query($conn, "DELETE FROM `items` WHERE `id` = '".$i_item['id']."' AND `owner` = '".$user['user_id']."'");
            
            if (!$delete_item) {
                response('Đã xảy ra lỗi! Hãy báo ad!');
                
                die();
            }
        } else {
            response('Item ' .$items[$i]. ' not found!');
            
            die();
        }
    }
    
    $next_item_grade = get_up_type_item($item_grade);
    
    if (!$next_item_grade) {
        response('Item này đã là mạnh nhất');
        
        die();
    }
    
    $i_up_list = $base_items[$item_type][$next_item_grade];
    
    if ($i_up_list === null) {
        response('Type of Item undefined');
        
        die();
    }
    
    $next_item_option = $i_up_list[rand(0, count($i_up_list) - 1)];
    
    $sub_option_key = array_keys($item_sub_options);
    
    $rand_sok = rand(0, count($sub_option_key) - 1);
    
    $sub_option_type = $sub_option_key[$rand_sok];
    
    $sub_option_min = $item_sub_options[$sub_option_type][$next_item_grade]['min'];
    
    $sub_option_max = $item_sub_options[$sub_option_type][$next_item_grade]['min'];
    
    $sub_option_value = rand($sub_option_min, $sub_option_max);
    
    $update_item = mysqli_query($conn, "UPDATE `items` SET `item_option` = '$next_item_option', `sub_option_type` = '$sub_option_type', `sub_option` = '$sub_option_value' WHERE `id` = '".$item_id."'");
    
    $cal_gold = intval($user['gold']) - $get_gold;
    
    $update_user = mysqli_query($conn, "UPDATE `users` SET `gold` = '$cal_gold' WHERE `id` = '".$user['user_id']."'");
    
    if ($update_item && $update_user) {
        echo json_encode([
            'success' => 1,
            'gold' => $cal_gold,
            'item_insure' => 0,
            'data' => [
                'id' => intval($item_id),
                'option' => intval($next_item_option),
                'sub_option' => intval($sub_option_value),
                'sub_option_type' => $sub_option_type
            ]
        ]);
    } else {
        response('Đã xảy ra lỗi!');
    }
    
} else {
    response('Invalid request');
}