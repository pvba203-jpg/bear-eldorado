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
    
    if ($gacha_need[$gacha_type] !== null) {
        $gc_need = $gacha_need[$gacha_type];
        $cur_ruby = intval($user['ruby']);
        $cur_bp = intval($user['bonus_point']);
        
        $need = intval($gc_need['value']);
        
        if (intval($data['oncemore']) > 0) {
            $need = $need - ($need * 10) / 100; // trừ 10% nếu gacha tiếp
        }
        
        if ($gc_need['type'] == 'ruby' && $cur_ruby < $need) {
            response('Thiếu ruby!');
        } else if ($gc_need['type'] == 'bp' && $cur_bp < $need) {
            response('Thiếu BP!');
        } else {
            
            if ($gc_need['type'] == 'ruby') {
                $tru = $cur_ruby - $need;
                
                $query = mysqli_query($conn, "UPDATE `users` SET `ruby` = $tru WHERE `session` = '$auth_token'");
                
                $char_data = [];
                
                if ($query) {
                    
                    if ($gacha_type == 5) {
                        
                        $rand_plugin->addElement('3s', 60);
                            
                        $rand_plugin->addElement('4s', 20);
                            
                        $rand_plugin->addElement('5s', 15);
                            
                        $rand_plugin->addElement('6s', 0.5);
                            
                        $rand_plugin->addElement('7s', 0.25);
                            
                        $rand_plugin->addElement('8s', 0.05);
                        
                        $rand_plugin->addElement('3s_l', 3.2);
                        
                        $rand_plugin->addElement('5s_l', 1.05);
                        
                        for ($i = 1; $i <= 6; $i++) {
                            $rand_star = $rand_plugin->random();
                            
                            $rand_sr = $rand_star[0];
                            
                            if ($rand_sr == '3s' || $rand_sr == '3s_l') {
                                $chars = $three_stars;
                            } else if ($rand_sr == '4s') {
                                $chars = $four_stars;
                            } else if ($rand_sr == '5s' || $rand_sr == '5s_l') {
                                $chars = $five_stars;
                            } else if ($rand_sr == '6s') {
                                $chars = $six_stars;
                            } else if ($rand_sr == '7s') {
                                $chars = $seven_stars;
                            } else if ($rand_sr == '8s') {
                                $chars = $eight_stars;
                            } else {
                                $chars = $three_stars;
                            }
                            
                            $rand_chars = rand(0, (count($chars) - 1));
                            
                            $successfull_char = $chars[$rand_chars];
                            
                            $gg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `chars` ORDER BY `id` DESC LIMIT 1"));
                            
                            $count_chars_db = intval($gg['id']) + 1;
                            
                            $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                            
                            $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                            
                            $successfull_char_star = $char_star[$successfull_char]['star'];
                            
                            $successfull_char_max = $char_star[$successfull_char]['max_level'];
                            
                            mysqli_query($conn, "INSERT INTO `chars`(`id`, `char_base_id`, `exp`, `max_level`, `level`, `position`, `locked`, `selected`, `star`, `owner`) VALUES ($count_chars_db,$successfull_char,0,$successfull_char_max,1,0,0,0,$successfull_char_star,'".$user['user_id']."')");
                            
                            $char_data[] = [
                                'id' => $count_chars_db,
                                'ch_num' => $successfull_char,
                                'star' => $successfull_char_star
                            ];
                        }
                    } else if ($gacha_type == 4) {
                        // for ($i = 0; $i < 6; $i++) {
                        
                            $rand_plugin->addElement('3s', 90);
                                
                            $rand_plugin->addElement('4s', 5);
                                
                            $rand_plugin->addElement('5s', 1);
                                
                            $rand_plugin->addElement('6s', 0.1);
                            
                            $rand_plugin->addElement('3s_l', 3.9);
                            
                            $rand_star = $rand_plugin->random();
                            
                            $rand_sr = $rand_star[0];
                            
                            if ($rand_sr == '3s' || $rand_sr == '3s_l') {
                                $chars = $three_stars;
                            } else if ($rand_sr == '4s') {
                                $chars = $four_stars;
                            } else if ($rand_sr == '5s') {
                                $chars = $five_stars;
                            } else if ($rand_sr == '6s') {
                                $chars = $six_stars;
                            }
                            
                            $rand_chars = rand(0, (count($chars) - 1));
                            
                            $successfull_char = $chars[$rand_chars];
                            
                            $gg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `chars` ORDER BY `id` DESC LIMIT 1"));
                            
                            $count_chars_db = intval($gg['id']) + 1;
                            
                            $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                            
                            $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                            
                            $successfull_char_star = $char_star[$successfull_char]['star'];
                            
                            $successfull_char_max = $char_star[$successfull_char]['max_level'];
                            
                            mysqli_query($conn, "INSERT INTO `chars`(`id`, `char_base_id`, `exp`, `max_level`, `level`, `position`, `locked`, `selected`, `star`, `owner`) VALUES ($count_chars_db,$successfull_char,0,$successfull_char_max,1,0,0,0,$successfull_char_star,'".$user['user_id']."')");
                            
                            $char_data[] = [
                                'id' => $count_chars_db,
                                'ch_num' => $successfull_char,
                                'star' => $successfull_char_star
                            ];
                        // }
                    } else if ($gacha_type == 3) {
                        // for ($i = 0; $i < 6; $i++) {
                            
                            $rand_plugin->addElement('1s', 70);
                                
                            $rand_plugin->addElement('2s', 20);
                                
                            $rand_plugin->addElement('3s', 5);
                                
                            $rand_plugin->addElement('4s', 2.5);
                            
                            $rand_plugin->addElement('5s', 0.5);
                            
                            $rand_plugin->addElement('6s', 0.05);
                            
                            $rand_plugin->addElement('1s_l', 1.95);
                            
                            $rand_star = $rand_plugin->random();
                            
                            $rand_sr = $rand_star[0];
                            
                            if ($rand_sr == '1s' || $rand_sr == '1s_l') {
                                $chars = $default_chars;
                            } else if ($rand_sr == '2s') {
                                $chars = $two_stars;
                            } else if ($rand_sr == '3s') {
                                $chars = $three_stars;
                            } else if ($rand_sr == '4s') {
                                $chars = $four_stars;
                            } else if ($rand_sr == '5s') {
                                $chars = $five_stars;
                            } else if ($rand_sr == '6s') {
                                $chars = $six_stars;
                            }
                            
                            $rand_chars = rand(0, (count($chars) - 1));
                            
                            $successfull_char = $chars[$rand_chars];
                            
                            $gg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `chars` ORDER BY `id` DESC LIMIT 1"));
                            
                            $count_chars_db = intval($gg['id']) + 1;
                            
                            $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                            
                            $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                            
                            $successfull_char_star = $char_star[$successfull_char]['star'];
                            
                            $successfull_char_max = $char_star[$successfull_char]['max_level'];
                            
                            mysqli_query($conn, "INSERT INTO `chars`(`id`, `char_base_id`, `exp`, `max_level`, `level`, `position`, `locked`, `selected`, `star`, `owner`) VALUES ($count_chars_db,$successfull_char,0,$successfull_char_max,1,0,0,0,$successfull_char_star,'".$user['user_id']."')");
                            
                            $char_data[] = [
                                'id' => $count_chars_db,
                                'ch_num' => $successfull_char,
                                'star' => $successfull_char_star
                            ];
                        // }
                    } else if ($gacha_type == 2) {
                        // for ($i = 0; $i < 6; $i++) {
                            
                            $rand_plugin->addElement('1s', 90);
                                
                            $rand_plugin->addElement('2s', 5);
                                
                            $rand_plugin->addElement('3s', 2.5);
                                
                            $rand_plugin->addElement('4s', 0.5);
                            
                            $rand_plugin->addElement('5s', 0.05);
                            
                            $rand_plugin->addElement('1s_l', 1.95);
                            
                            $rand_star = $rand_plugin->random();
                            
                            $rand_sr = $rand_star[0];
                            
                            if ($rand_sr == '1s' || $rand_sr == '1s_l') {
                                $chars = $default_chars;
                            } else if ($rand_sr == '2s') {
                                $chars = $two_stars;
                            } else if ($rand_sr == '3s') {
                                $chars = $three_stars;
                            } else if ($rand_sr == '4s') {
                                $chars = $four_stars;
                            } else if ($rand_sr == '5s') {
                                $chars = $five_stars;
                            }
                            
                            $rand_chars = rand(0, (count($chars) - 1));
                            
                            $successfull_char = $chars[$rand_chars];
                            
                            $gg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `chars` ORDER BY `id` DESC LIMIT 1"));
                            
                            $count_chars_db = intval($gg['id']) + 1;
                            
                            $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                            
                            $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                            
                            $successfull_char_star = $char_star[$successfull_char]['star'];
                            
                            $successfull_char_max = $char_star[$successfull_char]['max_level'];
                            
                            mysqli_query($conn, "INSERT INTO `chars`(`id`, `char_base_id`, `exp`, `max_level`, `level`, `position`, `locked`, `selected`, `star`, `owner`) VALUES ($count_chars_db,$successfull_char,0,$successfull_char_max,1,0,0,0,$successfull_char_star,'".$user['user_id']."')");
                            
                            $char_data[] = [
                                'id' => $count_chars_db,
                                'ch_num' => $successfull_char,
                                'star' => $successfull_char_star
                            ];
                        // }
                    }
                    
                    $user = mysqli_fetch_assoc($query);
                    
                    echo json_encode([
                        'bonus_point' => intval($user['bonus_point']),
                        'ruby' => intval($user['ruby']),
                        'success' => 1,
                        'x2_event' => 0,
                        'data' => $char_data
                    ]);
                }
            }
            
            
            if ($gc_need['type'] == 'bp') {
                $tru = $cur_bp - $need;
                
                $query = mysqli_query($conn, "UPDATE `users` SET `bonus_point` = $tru WHERE `session` = '$auth_token'");
                
                if ($gacha_type == 6) {
                    $rand_plugin->addElement('5s', 90);
                    
                    $rand_plugin->addElement('6s', 7.5);
                    
                    $rand_plugin->addElement('7s', 2.5);
                    
                    $rand_star = $rand_plugin->random();
                    
                    $rand_sr = $rand_star[0];
                    
                    if ($rand_sr == '5s') {
                        $chars = $five_stars;
                    } else if ($rand_sr == '6s') {
                        $chars = $six_stars;
                    } else if ($rand_sr == '7s') {
                        $chars = $seven_stars;
                    } else {
                        $chars = $three_stars;
                    }
                    
                    if ($query) {
                        // if ($gacha_type == 5) {
                            // for ($i = 0; $i < 6; $i++) {
                            //     $rand_chars = rand(0, (count($chars) - 1));
                                
                            //     $successfull_char = $chars[$rand_chars];
                                
                            //     $count_chars_db = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `chars`")) + $i;
                                
                            //     $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                                
                            //     $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                                
                            //     $successfull_char_star = $char_star[$successfull_char]['star'];
                                
                            //     $char_data[] = [
                            //         'id' => $count_chars_db,
                            //         'ch_num' => $successfull_char,
                            //         'star' => $successfull_char_star
                            //     ];
                            // }
                        // } else {
                            // for ($i = 0; $i < 6; $i++) {
                                $rand_chars = rand(0, (count($chars) - 1));
                                
                                $successfull_char = $chars[$rand_chars];
                                
                                $gg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `chars` ORDER BY `id` DESC LIMIT 1"));
                                
                                $count_chars_db = intval($gg['id']) + 1;
                                
                                $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                                
                                $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                                
                                $successfull_char_star = $char_star[$successfull_char]['star'];
                                
                                $successfull_char_max = $char_star[$successfull_char]['max_level'];
                                
                                mysqli_query($conn, "INSERT INTO `chars`(`id`, `char_base_id`, `exp`, `max_level`, `level`, `position`, `locked`, `selected`, `star`, `owner`) VALUES ($count_chars_db,$successfull_char,0,$successfull_char_max,1,0,0,0,$successfull_char_star,'".$user['user_id']."')");
                                
                                $char_data[] = [
                                    'id' => $count_chars_db,
                                    'ch_num' => $successfull_char,
                                    'star' => $successfull_char_star
                                ];
                            // }
                        // }
                        
                        $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                        
                        $user = mysqli_fetch_assoc($query);
                        
                        echo json_encode([
                            'bonus_point' => $user['bonus_point'],
                            'ruby' => $user['ruby'],
                            'success' => 1,
                            'x2_event' => 0,
                            'data' => $char_data
                        ]);
                    }
                } else if ($gacha_type == 7) {
                    
                    // $rand_plugin->addElement('6s', 90);
                    
                    // $rand_plugin->addElement('7s', 7.5);
                    
                    // $rand_plugin->addElement('8s', 2.5);
                    
                    $rand_plugin->addElement('6s', 30);
                    
                    $rand_plugin->addElement('7s', 20);
                    
                    $rand_plugin->addElement('8s', 50);
                    
                    $rand_star = $rand_plugin->random();
                    
                    $rand_sr = $rand_star[0];
                    
                    if ($rand_sr == '6s') {
                        $chars = $six_stars;
                    } else if ($rand_sr == '7s') {
                        $chars = $seven_stars;
                    } else if ($rand_sr == '8s') {
                        $chars = $eight_stars;
                    } else {
                        $chars = $three_stars;
                    }
                    
                    if ($query) {
                        // if ($gacha_type == 5) {
                            // for ($i = 0; $i < 6; $i++) {
                            //     $rand_chars = rand(0, (count($chars) - 1));
                                
                            //     $successfull_char = $chars[$rand_chars];
                                
                            //     $count_chars_db = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `chars`")) + $i;
                                
                            //     $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                                
                            //     $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                                
                            //     $successfull_char_star = $char_star[$successfull_char]['star'];
                                
                            //     $char_data[] = [
                            //         'id' => $count_chars_db,
                            //         'ch_num' => $successfull_char,
                            //         'star' => $successfull_char_star
                            //     ];
                            // }
                        // } else {
                            // for ($i = 0; $i < 6; $i++) {
                                $rand_chars = rand(0, (count($chars) - 1));
                                
                                $successfull_char = $chars[$rand_chars];
                                
                                $gg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM `chars` ORDER BY `id` DESC LIMIT 1"));
                                
                                $count_chars_db = intval($gg['id']) + 1;
                                
                                $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                                
                                $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                                
                                $successfull_char_star = $char_star[$successfull_char]['star'];
                                
                                $successfull_char_max = $char_star[$successfull_char]['max_level'];
                                
                                mysqli_query($conn, "INSERT INTO `chars`(`id`, `char_base_id`, `exp`, `max_level`, `level`, `position`, `locked`, `selected`, `star`, `owner`) VALUES ($count_chars_db,$successfull_char,0,$successfull_char_max,1,0,0,0,$successfull_char_star,'".$user['user_id']."')");
                                
                                $char_data[] = [
                                    'id' => $count_chars_db,
                                    'ch_num' => $successfull_char,
                                    'star' => $successfull_char_star
                                ];
                            // }
                        // }
                        
                        $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                        
                        $user = mysqli_fetch_assoc($query);
                        
                        echo json_encode([
                            'bonus_point' => $user['bonus_point'],
                            'ruby' => $user['ruby'],
                            'success' => 1,
                            'x2_event' => 0,
                            'data' => $char_data
                        ]);
                    }
                }
            }
            
            
            // if ($gc_need['type'] === null) {
            //     // $tru = $cur_bp - $need;
                
            //     // $query = mysqli_query($conn, "UPDATE `users` SET `bonus_point` = $tru WHERE `session` = '$auth_token'");
                
            //     // if ($query) {
            //         $chars = $gc_need['chars'];
                    
            //         // if ($gacha_type == 5) {
            //             // for ($i = 0; $i < 6; $i++) {
            //             //     $rand_chars = rand(0, (count($chars) - 1));
                            
            //             //     $successfull_char = $chars[$rand_chars];
                            
            //             //     $count_chars_db = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `chars`")) + $i;
                            
            //             //     $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                            
            //             //     $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                            
            //             //     $successfull_char_star = $char_star[$successfull_char]['star'];
                            
            //             //     $char_data[] = [
            //             //         'id' => $count_chars_db,
            //             //         'ch_num' => $successfull_char,
            //             //         'star' => $successfull_char_star
            //             //     ];
            //             // }
            //         // } else {
            //             // for ($i = 0; $i < 6; $i++) {
            //                 $rand_chars = rand(0, (count($chars) - 1));
                            
            //                 $successfull_char = $chars[$rand_chars];
                            
            //                 $count_chars_db = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM `chars`"));
                            
            //                 $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                            
            //                 $char_star = json_decode(file_get_contents('../data/chars.json'), true);
                            
            //                 $successfull_char_star = $char_star[$successfull_char]['star'];
                            
            //                 $char_data[] = [
            //                     'id' => $count_chars_db,
            //                     'ch_num' => $successfull_char,
            //                     'star' => $successfull_char_star
            //                 ];
            //             // }
            //         // }
                    
            //         $query = mysqli_query($conn, "SELECT * FROM `users` WHERE `session` = '$auth_token'");
                    
            //         $user = mysqli_fetch_assoc($query);
                    
            //         echo json_encode([
            //             'bonus_point' => $user['bonus_point'],
            //             'ruby' => $user['ruby'],
            //             'success' => 1,
            //             'x2_event' => 0,
            //             'data' => $char_data
            //         ]);
            //     }
            // }
            
            if ($gc_need['type'] === null) {
                response('Không hỗ trợ gói này!');
            }
            
        }
    } else {
        response('Invalid request');
    }
    
    // if ($event_type == 12 || $event_type == 999) {
    //     echo json_encode([
    //         'EVENT_TYPE' => 999,
    //         'STATE' => 'ok',
    //         'event_arr' => $event_arr,
    //         'is_subscribe' => 'no',
    //         'limited_package_buy_num' => '0,0,0,0',
    //         'limited_package_time' => '1678374000||1678892399'
    //     ]);
    // }
    
} else {
    response('Invalid request');
}