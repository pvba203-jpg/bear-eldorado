<?php

require '../Game.php';

require 'vendor/autoload.php';

use wataridori\BiasRandom\BiasRandom;

$data = json_decode(file_get_contents('php://input'), true);

$rand_plugin = new BiasRandom();

if (isset($data['auth_token'], $data['version'], $data['id'], $data['oncemore']) && !empty($data['auth_token']) && !empty($data['version']) && !empty($data['id'])) {
    $auth_token = $data['auth_token'];
    $version = $data['version'];
    $gacha_type = $data['id'];
    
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
    
    if ($item_gacha[$gacha_type] !== null) {
        $gacha_info = $item_gacha[$gacha_type];
        $gacha_need = $gacha_info['value'];
        $current_ruby = intval($user['ruby']);
        
        if (intval($data['oncemore']) > 0) {
            $gacha_need = $gacha_need - ($gacha_need * 10) / 100;
        }
        
        if ($current_ruby < $gacha_need) {
            response('Thiếu ruby!');
        } else {
            $cal = $current_ruby - $gacha_need;
            
            $items_gacha = [];
            
            $item_to_gacha = $gacha_info['item_list'];
            
            $user_upgrade = upgrade_data_as_array($user['upgrade_data']);
            
            $storage_item = $user_upgrade[8];
            
            $count_items = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `items` WHERE `owner` = '".$user['user_id']."'"));
            
            if ($count_items >= $storage_item) {
                response('Xả kho đi!');
                
                die();
            }
            
            if ($gacha_type != 4 && $gacha_type != 5) {
                if ($gacha_type == 1) {
                    $gacha_list_item = $item_to_gacha[rand(0, count($item_to_gacha) - 1)];
                    
                    $result_item = $gacha_list_item[rand(0, count($gacha_list_item) - 1)];
                    
                    $get_default_item_info = json_decode(file_get_contents('../data/items.json'), true);
                    
                    $test_q = mysqli_query($conn, "SELECT * FROM `items` ORDER BY `id` DESC LIMIT 1");
                    
                    if (mysqli_num_rows($test_q) > 0) {
                        $g_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `items` ORDER BY `id` DESC LIMIT 1"));
                        
                        $id = intval($g_id['id']) + 1;
                    } else {
                        $id = 1;
                    }
                    
                    $option = intval($result_item);
                    
                    $r_sub_o = array_keys($item_sub_options);
                    
                    $r_sub_o_1 = rand(0, count($r_sub_o) - 1);
                    
                    $sub_option_type = $r_sub_o[$r_sub_o_1];
                    
                    $r_sub_o_min = $item_sub_options[$sub_option_type]['f']['min'];
                    $r_sub_o_max = $item_sub_options[$sub_option_type]['f']['max'];
                    
                    $r_sub_o_2 = rand($r_sub_o_min, $r_sub_o_max);
                    
                    $sub_option = $r_sub_o_2;
                    
                    $g_posi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `items` WHERE `owner` = '".$user['user_id']."'"));
                    
                    $position = $g_posi + 1;
                    
                    $item_q = mysqli_query($conn, "INSERT INTO `items` SET `id` = '$id', `locked` = 0, `item_option` = $option, `charactor_id` = 0, `socket_index` = 0, `position` = $position, `sub_option` = $sub_option, `sub_option_type` = '$sub_option_type', `owner` = '".$user['user_id']."'");
                    
                    if ($item_q) {
                        $user_q = mysqli_query($conn, "UPDATE `users` SET `ruby` = '".$cal."' WHERE `id` = '".$user['id']."'");
                        
                        if ($user_q) {
                            echo json_encode([
                                'success' => 1,
                                'bonus_point' => intval($user['bonus_point']),
                                'ruby' => $cal,
                                'data' => [
                                    [
                                        'id' => $id,
                                        'option' => $option,
                                        'sub_option' => $sub_option,
                                        'sub_option_type' => $sub_option_type
                                    ]
                                ]
                            ]);
                        } else {
                            response('Đã xảy ra lỗi!');
                        }
                    } else {
                        response('Đã xảy ra lỗi!');
                    }
                } else if ($gacha_type == 2 || $gacha_type == 3) {
                    // $gacha_list_item = $item_to_gacha[rand(0, count($item_to_gacha) - 1)];
                    
                    // $list_type_item = array_keys($item_to_gacha);
                    
                    // $type_item_r = rand(0, count($list_type_item) - 1);
                    
                    // $type_of_item = $list_type_item[$type_item_r];
                    
                    // $gacha_list_item = $item_to_gacha[$type_of_item]
                    
                    $rand_plugin->addElement('e', 30);
                    
                    $rand_plugin->addElement('d', 40);
                    
                    $rand_plugin->addElement('c', 30);
                    
                    $start_random = $rand_plugin->random();
                    
                    $type_item = $start_random[0];
                    
                    $gacha_list_item = $item_to_gacha[$type_item][rand(0, count($item_to_gacha[$type_item]) - 1)];
                    
                    $result_item = $gacha_list_item[rand(0, count($gacha_list_item) - 1)];
                    
                    file_put_contents('debug.txt', json_encode($item_to_gacha));
                    
                    $test_q = mysqli_query($conn, "SELECT * FROM `items` ORDER BY `id` DESC LIMIT 1");
                    
                    if (mysqli_num_rows($test_q) > 0) {
                        $g_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `items` ORDER BY `id` DESC LIMIT 1"));
                        
                        $id = intval($g_id['id']) + 1;
                    } else {
                        $id = 1;
                    }
                    
                    $option = intval($result_item);
                    
                    $r_sub_o = array_keys($item_sub_options);
                    
                    $r_sub_o_1 = rand(0, count($r_sub_o) - 1);
                    
                    $sub_option_type = $r_sub_o[$r_sub_o_1];
                    
                    $r_sub_o_min = $item_sub_options[$sub_option_type][$type_item]['min'];
                    $r_sub_o_max = $item_sub_options[$sub_option_type][$type_item]['max'];
                    
                    $r_sub_o_2 = rand($r_sub_o_min, $r_sub_o_max);
                    
                    $sub_option = $r_sub_o_2;
                    
                    $g_posi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `items` WHERE `owner` = '".$user['user_id']."'"));
                    
                    $position = $g_posi + 1;
                    
                    $item_q = mysqli_query($conn, "INSERT INTO `items` SET `id` = '$id', `locked` = 0, `item_option` = $option, `charactor_id` = 0, `socket_index` = 0, `position` = $position, `sub_option` = $sub_option, `sub_option_type` = '$sub_option_type', `owner` = '".$user['user_id']."'");
                    
                    if ($item_q) {
                        $user_q = mysqli_query($conn, "UPDATE `users` SET `ruby` = '".$cal."' WHERE `id` = '".$user['id']."'");
                        
                        echo json_encode([
                            'success' => 1,
                            'bonus_point' => intval($user['bonus_point']),
                            'ruby' => $cal,
                            'data' => [
                                [
                                    'id' => $id,
                                    'option' => $option,
                                    'sub_option' => $sub_option,
                                    'sub_option_type' => $sub_option_type
                                ]
                            ]
                        ]);
                    } else {
                        response('Đã xảy ra lỗi!');
                    }
                }
            } else {
                // {
                    $rand_plugin->addElement('c', 50);
                    
                    $rand_plugin->addElement('b', 20);
                    
                    $rand_plugin->addElement('a', 20);
                    
                    $rand_plugin->addElement('s', 10);
                    
                    for ($i = 1; $i <= 6; $i++) {
                        $start_random = $rand_plugin->random();
                        
                        $type_item = $start_random[0];
                        
                        $gacha_list_item = $item_to_gacha[$type_item][rand(0, count($item_to_gacha[$type_item]) - 1)];
                        
                        $result_item = $gacha_list_item[rand(0, count($gacha_list_item) - 1)];
                        
                        file_put_contents('debug.txt', json_encode($item_to_gacha));
                        
                        $test_q = mysqli_query($conn, "SELECT * FROM `items` ORDER BY `id` DESC LIMIT 1");
                        
                        if (mysqli_num_rows($test_q) > 0) {
                            $g_id = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `items` ORDER BY `id` DESC LIMIT 1"));
                            
                            $id = intval($g_id['id']) + 1;
                        } else {
                            $id = 1;
                        }
                        
                        $option = intval($result_item);
                        
                        $r_sub_o = array_keys($item_sub_options);
                        
                        $r_sub_o_1 = rand(0, count($r_sub_o) - 1);
                        
                        $sub_option_type = $r_sub_o[$r_sub_o_1];
                        
                        $r_sub_o_min = $item_sub_options[$sub_option_type][$type_item]['min'];
                        $r_sub_o_max = $item_sub_options[$sub_option_type][$type_item]['max'];
                        
                        $r_sub_o_2 = rand($r_sub_o_min, $r_sub_o_max);
                        
                        $sub_option = $r_sub_o_2;
                        
                        $g_posi = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `items` WHERE `owner` = '".$user['user_id']."'"));
                        
                        $position = $g_posi + 1;
                        
                        $item_q = mysqli_query($conn, "INSERT INTO `items` SET `id` = '$id', `locked` = 0, `item_option` = $option, `charactor_id` = 0, `socket_index` = 0, `position` = $position, `sub_option` = $sub_option, `sub_option_type` = '$sub_option_type', `owner` = '".$user['user_id']."'");
                    
                        if ($item_q) {
                            $user_q = mysqli_query($conn, "UPDATE `users` SET `ruby` = '".$cal."' WHERE `id` = '".$user['id']."'");
                            
                            $items_gacha[] = [
                                'id' => $id,
                                'option' => $option,
                                'sub_option' => $sub_option,
                                'sub_option_type' => $sub_option_type
                            ];
                        } else {
                            response('Đã xảy ra lỗi!');
                            
                            die();
                        }
                    }
                    
                    echo json_encode([
                        'success' => 1,
                        'bonus_point' => intval($user['bonus_point']),
                        'ruby' => $cal,
                        'data' => $items_gacha
                    ]);
                // }
                // }
            }
        }
    } else {
        response('Invalid request');
    }
    
} else {
    response('Invalid request');
}