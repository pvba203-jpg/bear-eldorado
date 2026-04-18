<?php

require '../Game.php';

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
    
    $qr = mysqli_query($conn, "SELECT * FROM `mail` WHERE `user` = '".$user['id']."'");
    
    $r_data = [];
    
    if ($qr) {
        while ($r = mysqli_fetch_assoc($qr)) {
            $is_expired = 0;
            if (strtotime(date('Y-m-d h:i:s')) > strtotime($r['expired_at'])) {
                $is_expired = 1;
            }
            
            if ($r['type'] == 'CHAR' && !$is_expired) {
                $cur_storage = get_current_storage($user['id']);
                $cur_user_chars = count_user_chars($user['user_id']);
                
                if ($cur_user_chars < $cur_storage) {
                    $c_data = json_decode(file_get_contents('../data/chars.json'), true);
                    
                    if ($c_data[intval($r['value'])]) {
                        $char = $c_data[intval($r['value'])];
                        
                        $char_base_id = intval($r['value']);
                        
                        $exp = 0;
                        
                        $level = 1;
                        
                        $max_level = intval($char['max_level']);
                        
                        $v = mysqli_query($conn, "SELECT * FROM `chars` WHERE `owner` = '".$user['user_id']."'");
                        
                        $position = mysqli_num_rows($v) + 1;
                        
                        $star = intval($char['star']);
                        
                        $value = $r['value'];
                        
                        $c = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `chars` ORDER BY `id` DESC LIMIT 1"));
                        
                        $id = intval($c['id']) + 1;
                        
                        $q = mysqli_query($conn, "INSERT INTO `chars`(`id`,`char_base_id`, `exp`, `max_level`, `level`, `position`, `locked`, `selected`, `star`, `owner`) VALUES ('$id','$char_base_id','$exp','$max_level','$level','$position','0','0','$star','".$user['user_id']."')");
                        
                        $q2 = mysqli_query($conn, "DELETE FROM `mail` WHERE `id` = '".$r['id']."'");
                        
                        if ($q && $q2) {
                            $r_data[] = [
                                'type' => 'CHAR',
                                'value' => [
                                    'char_base_id' => $char_base_id,
                                    'exp' => $exp,
                                    'id' => $id,
                                    'level' => $level,
                                    'max_level' => $max_level,
                                    'position' => $position,
                                    'star' => $star,
                                    'value' => $value
                                ]
                            ];
                        } else {
                            response('error!');
                            
                            die();
                        }
                    } else {
                        response('Invalid charactor!');
                        
                        die();
                    }
                } else {
                    response('Kho nhân vật đang đầy!');
                    
                    die();
                }
            }
        }
    }
    
    echo json_encode([
        'success' => 1,
        'data' => $r_data
    ]);
} else {
    response('Invalid request');
}