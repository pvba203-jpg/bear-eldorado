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
    
    $get_list = mysqli_query($conn, "SELECT * FROM `pvp_ranking` ORDER BY `score` DESC");
    
    $d = [];
    
    $i = 0;
    
    while ($r = mysqli_fetch_assoc($get_list)) {
        $i++;
        
        $rank_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `users` WHERE `user_id` = '".$r['game_user_id']."'"));
        
        $check_blacklist = mysqli_query($conn, "SELECT * FROM `blacklist` WHERE `user_id` = '".$rank_user['id']."'");
        
        if ($i <= 5) {
            if (mysqli_num_rows($check_blacklist) <= 0) {
                $d[] = [
                    'game_user_id' => intval($r['game_user_id']),
                    'score' => intval($r['score']),
                    'user' => [
                        'id' => intval($rank_user['id']),
                        'level' => intval($rank_user['level']),
                        'username' => $rank_user['username']
                    ]
                ];
            }
        }
        
        if ($r['game_user_id'] == $user['user_id']) {
            $u = $i;
            
            $s = $r['score'];
        }
    }
	
	if (!$u || !$s) {
		$u = 0;
		$s = 0;
	}
    
    echo json_encode([
        'success' => 1,
        'rank' => $u,
        'data' => $d,
        'score' => intval($s)
    ]);
    
    
} else {
    response('Invalid request');
}