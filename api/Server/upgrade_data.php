<?php

require '../../Game.php';

$data = json_decode(file_get_contents('php://input'), true);

if (isset($data['auth_token'], $data['version'], $data['position']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['position'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $up_position = intval($data['position']);
    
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
    
    $up_data = upgrade_data_as_array($user['upgrade_data']);
    
    $cal_upgrade = cal_upgrade($up_data[$up_position - 1], $up_position, intval($user['level']));
    
    if ($cal_upgrade['status']) {
        $need_value = $cal_upgrade['need'];
        
        $require = $cal_upgrade['type'];
        
        $user_cash = intval($user[$require]);
        
        if ($user_cash < $need_value) {
            response('Không đủ chi phí để nâng cấp!');
            
            die();
        }
        
        $up_data[$up_position - 1] = $up_data[$up_position - 1] + 1;
        
        $user_up = upgrade_data_as_data($up_data);
        
        $trutru = intval($user_cash) - intval($need_value);
        
        $q = mysqli_query($conn, "UPDATE `users` SET `$require` = '".$trutru."', `upgrade_data` = '$user_up' WHERE `id` = '".$user['id']."'");
        
        if ($q) {
            $rr = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
            $res = mysqli_fetch_assoc($rr);
            
            echo json_encode([
                'success' => 1,
                'msg' => 'Nâng cấp thành công!',
                'data' => [
                    'gold' => intval($res['gold']),
                    'ruby' => intval($res['ruby']),
                    'level' => intval($up_data[$up_position - 1])
                ]
            ]);
        } else {
            response('Fail!');
        }
        
    } else {
        response('Không đủ level!');
    }
} else {
    response('Invalid request');
}