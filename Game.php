<?php
date_default_timezone_set("Asia/Ho_Chi_Minh");

$package_time = "1678381200";
$cur_version = "V1.2.0";
$time = date("Ymd");
$timestamp = microtime();
$cur_date = date("Y-m-d h:i:s");

$hard_mode_stage_max = 200;

$db = array(
    'localhost',
    'asakodev_el',
    'asakodev_el',
    'asakodev_el'
);

$conn = mysqli_connect($db[0], $db[1], $db[2], $db[3]);

mysqli_set_charset($conn, "utf8mb4");

if (mysqli_connect_errno()) {
    die("WEBSITE ĐANG BẢO TRÌ!");
}

function response($message = '', $status = 0) {
    echo json_encode([ 'success' => $status, 'msg' => $message ]);
    
    return true;
}

function response_auth($auth_token) {
    echo json_encode([ 'success' => 1, 'msg' => 'Đã đăng nhập thành công!', 'auth_token' => $auth_token ]);
    
    return true;
}

function create_id() {
    return uniqid()."-".uniqid()."-".rand(0, 999999);
}

function create_uid($email) {
    return substr($email, 0, strrpos($email, '@'))."_".rand(1000, 25212012);
}

function get_email($email) {
    return substr($email, 0, strrpos($email, '@'));
}

// ...

$char_max_level = [
    '1' => 40,
    '2' => 50,
    '3' => 60,
    '4' => 70,
    '5' => 80,
    '6' => 90,
    '7' => 100,
    '8' => 110
];

// chars

$default_chars = array(1,2,3,4,25,31,37,69);

$two_stars = array(5, 10, 15, 20, 26, 32, 38, 43, 51, 57, 70, 76);

$three_stars = array(6, 11, 16, 21, 27, 33, 39, 44, 52, 58, 71, 77);

$four_stars = array(7, 12, 17, 22, 28, 34, 40, 45, 53, 59, 72, 78);

$five_stars = array(8, 13, 18, 23, 29, 35, 41, 46, 54, 60, 73, 79);

$six_stars = array(9, 14, 19, 24, 30, 36, 42, 47, 55, 61, 74, 80);

$seven_stars = array(48, 49, 50, 56, 62, 63, 64, 65, 66, 67, 68, 75, 81);

$eight_stars = array(82, 83, 84, 85, 86, 87, 88, 89, 90, 91, 92, 93, 94);

// gacha chars

$gacha_1_chars = array(
    1,2,3,4,25,31,37,69, // 1 star
    5, 10, 15, 20, 26, 32, 38, 43, 51, 57, 70, 76, // 2 stars
    6, 11, 16, 21, 27, 33, 39, 44, 52, 58, 71, 77 // 3 stars
);

$gacha_2_chars = $gacha_1_chars; // not limited

$gacha_3_chars = array(
    1,2,3,4,25,31,37,69, // 1 star
    5, 10, 15, 20, 26, 32, 38, 43, 51, 57, 70, 76, // 2 stars
    6, 11, 16, 21, 27, 33, 39, 44, 52, 58, 71, 77, // 3 stars
    7, 12, 17, 22, 28, 34, 40, 45, 53, 59, 72, 78, // 4 stars
    8, 13, 18, 23, 29, 35, 41, 46, 54, 60, 73, 79 // 5 stars
);

$gacha_4_chars = array(
    6, 11, 16, 21, 27, 33, 39, 44, 52, 58, 71, 77, // 3 stars
    7, 12, 17, 22, 28, 34, 40, 45, 53, 59, 72, 78, // 4 stars
    8, 13, 18, 23, 29, 35, 41, 46, 54, 60, 73, 79 // 5 stars
);

$gacha_5_chars = $gacha_4_chars; // x6

$gacha_bp_1 = $five_stars; // only 5 stars

$gacha_bp_2 = $six_stars; // only 6 stars

$gacha_need = [
    '1' => [
        'type' => null,
        'value' => 0,
        'chars' => $gacha_1_chars
    ],
    '2' => [
        'type' => 'ruby',
        'value' => 10,
        'chars' => $gacha_2_chars
    ],
    '3' => [
        'type' => 'ruby',
        'value' => 20,
        'chars' => $gacha_3_chars
    ],
    '4' => [
        'type' => 'ruby',
        'value' => 30,
        'chars' => $gacha_4_chars
    ],
    '5' => [
        'type' => 'ruby',
        'value' => 150,
        'chars' => $gacha_5_chars
    ],
    '6' => [
        'type' => 'bp',
        'value' => 75,
        'chars' => $gacha_bp_1
    ],
    '7' => [
        'type' => 'bp',
        'value' => 450,
        'chars' => $gacha_bp_2
    ]
];


$daily_default = [
    [
        'type' => 'gold',
        'value' => 10000
    ],
    [
        'type' => 'gold',
        'value' => 20000
    ],
    [
        'type' => 'char',
        'value' => 1
    ],
    [
        'type' => 'gold',
        'value' => 40000
    ],
    [
        'type' => 'gold',
        'value' => 50000
    ],
    [
        'type' => 'gold',
        'value' => 60000
    ],
    [
        'type' => 'ruby',
        'value' => 100
    ],
];

$quest_default = [
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ],
    [
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0,
        0
    ]
];

$event_arr = [
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1,
    -1
];

// exp level

$moreup_u = [
    '1' => [ 'min' => 1e3, 'max' => 7e3 ],
    '2' => [ 'min' => 4e3, 'max' => 18e3 ],
    '3' => [ 'min' => 9e3, 'max' => 33e3 ],
    '4' => [ 'min' => 16e3, 'max' => 54e3 ],
    '5' => [ 'min' => 25e3, 'max' => 8e4 ],
    '6' => [ 'min' => 36e3, 'max' => 11e4 ],
    '7' => [ 'min' => 49e3, 'max' => 15e4 ],
    '8' => [ 'min' => 36e3, 'max' => 2e5 ],
];

function cal_moreup_exp($star, $cur_level) {
    global $moreup_u;
    
    $min = $moreup_u[$star]['min'];
    
    $max = $moreup_u[$star]['max'];
    
    $cal = $min + ($max - $min) / (($star + 1) * 10) * $cur_level;
    
    return $cur_level == 1 ? $min : floor($cal);
}

function cal_upgrade_char($exp) {
    return $exp - ($exp * 5) / 100;
}

function cal_level_char($n, $position, $owner, $char_array = [null], $pre_info = null) {
    global $conn;
    
    $u = '';
    $i = '';
    $f = '';
    $s = '';
    $h = '';
    $o = '';
    $c = '';
    $r = '';
    $e = '';
    $t = '';
    
    if ($char_array[0] !== null) {
        $c_set = true;
    } else {
        $c_set = false;
    }
    
    for ($n['after_max_level'] = $n['before_max_level'], $u = 0, $i = 1; $i <= 4; $i++) {
        if ($c_set) {
                $f = $char_array[$i];
                $s = $position <= $f ? $f + 1 : $f;
                
                $query = mysqli_query($conn, "SELECT * FROM `chars` WHERE `position` = '$position' AND `owner` = '$owner'");
                
                $query_2 = mysqli_query($conn, "SELECT * FROM `chars` WHERE `position` = '$f' AND `owner` = '$owner'");
                
                $result = mysqli_fetch_assoc($query);
                
                $result_2 = mysqli_fetch_assoc($query_2);
                
                if ($result['char_base_id'] == $result_2['char_base_id']) {
                    $l = $result['char_base_id'];
                    $a = intval($result['star']);
                    $v = ($a + 3) * 10;
                    $y = $result['max_level'];
                    
                    if ($y <= $v + $u * 5 - 5) {
                        $u++;
                    }
                }
        }
        
        if ($pre_info !== null) {
            $result = [];
            
            $result['star'] = $pre_info['star'];
            
            $result['max_level'] = $pre_info['max_level'];
            
            $result['char_base_id'] = $pre_info['char_base_id'];
            
            $result['exp'] = $pre_info['exp'];
            
            $u = 0;
        }
        
        for ($n['after_max_level'] = intval($result['max_level']) + $u * 5, 
        $h = $result['char_base_id'],
        $o = star_based_max_level($result['star']),
        $o < $n['after_max_level'] && ($n['after_max_level'] = $o),
        $c = intval($result['exp']),
        $n['after_cur_level'] = $n['before_cur_level'],
        $r = $n['exp'] + $c,
        $e = $n['before_cur_level']; $e < $n['after_max_level']; $e++) {
            $t = get_need_char_exp_for_levelup($e);
            
            if ($r >= $t) {
                $r = $r - $t;
                $n['after_cur_level']++;
            }
        }
    }
        
        $n['after_exp'] = $r;
        
        if ($n['after_cur_level'] == $n['after_max_level']) {
            $n['after_exp'] = 0; 
            $n['after_exp_p'] = 0;
        } else {
            $t = get_need_char_exp_for_levelup($n['after_cur_level']);
            
            if ($t <= $n['after_exp']) {
                $n['after_exp'] = $t - 1;
            }
            
            $n['after_exp_p'] = floor($n['after_exp'] / $t * 100);
        }
    
    return $n;
}

function star_based_max_level($star) {
    switch ($star) {
        case 1:
            return 40;
        case 2:
            return 50;
        case 3:
            return 60;
        case 4:
            return 70;
        case 5:
            return 80;
        case 6:
            return 90;
        case 7:
            return 100;
        case 8:
            return 110;
        default:
            return false;
    }
}

function get_need_char_exp_for_levelup($n) {
    return $n * 50 + 50;
}

function get_need_gold_for_levelup($star_1, $star_2, $cur_level_1, $cur_level_2) {
    $r = ($star_1 - 1) * 100;
    $u = $cur_level_1 * 50;
    $f = $cur_level_2 * 100;
    
    return $r + $u + $f;
}

function cal_sell_char($char_cur_level, $star) {
    $i = $star;
    $r = $i * $i * 100;
    $f = $r * 4;
    $t = $char_cur_level;
    
    $u = floor($r + ($f - $r) / (($i + 1) * 10) * $t);
    
    return $u;
}

// alias chars

$ace = array(0, 1, 5, 6, 7, 8, 9, 63, 82);

$echo = array(0, 2, 10, 11, 12, 13, 14, 66, 83);

$smartie = array(0, 15, 16, 17, 18, 19, 67, 84);

$khan = array(0, 4, 20, 21, 22, 23, 24, 68, 85);

$lucy = array(0, 25, 26, 27, 28, 29, 30, [ 49, 50 ], [ 86, 87 ]);

$bebee = array(0, 31, 32, 33, 34, 35, 36, 64, 88);

$ruby = array(0, 37, 38, 39, 40, 41, 42, 65, 89);

$goldman = array(0, 0, 43, 44, 45, 46, 47, 48, 90);

$gingerman = array(0, 0, 51, 52, 53, 54, 55, 56, 91);

$bensi = array(0, 0, 57, 58, 59, 60, 61, 62, 92);

$jey = array(0, 69, 70, 71, 72, 73, 74, 75, 93);

$koo = array(0, 0, 76, 77, 78, 79, 80, 81, 94);

$char_evol = [
    'Ace' => $ace,
    'Echo' => $echo,
    'Smartie' => $smartie,
    'Khan' => $khan,
    'Lucy' => $lucy,
    'Bebee' => $bebee,
    'Ruby' => $ruby,
    'Goldman' => $goldman,
    'Gingerman' => $gingerman,
    'Bensi' => $bensi,
    'Jey' => $jey,
    'Koo' => $koo
];

function cal_evol_gold($star) {
    return $star * 5e3;
}

// stage

function gold_stage_win($stage) {
    return 300 + (30 * $stage);
}

function receive_exp_win($stage) {
    // cai lul ma lay cai nay ma cong vao =))
    return 47 + (($stage - 1) * 8);
}

function receive_exp_user($stage) {
    return round($stage * 1 / 2) * 5;
}

function receive_exp_fail() {
    return 2;
}

function get_level_max_exp($level) {
    $exp = 3 + $level * $level;
    
    if ($level >= 100) {
        $exp = $exp * 10;
    }
    
    return $exp;
}

function check_medal($medal) {
    switch ($medal) {
        case "A":
            return false;
        case "B":
            return ['A'];
        case "C":
            return ['A', 'B'];
        case "D":
            return ['A', 'B', 'C'];
        default:
            return ['A', 'B', 'C', 'D'];
    }
}

function generate_medal() {
    // $medal = [ 'C', 'B', 'A', 'A', 'A', 'A', 'B', 'C', 'D', 'A', 'B', 'D', 'A', 'C' ];
    
    $medal = [ 'A', 'B', 'A', 'A' ];
    
    $medal = $medal[rand(0, count($medal) - 1)];
    
    return $medal;
}

function stages_as_array($stages) {
    $stages = str_replace(',', '', $stages);
    
    return str_split($stages);
}

function stages_as_data($stages_array) {
    return implode(',', $stages_array);
}

function str_replace_first($search, $replace, $subject) {
    return implode($replace, explode($search, $subject, 2));
}

// upgrade

function tru_pt($sum, $percent) {
    return $sum - ($sum * $percent) / 100;
}

function cal_upgrade($level, $n, $user_level) {
    // $need = $level * 1e3;
    
    $status = true;
    
    switch ($n) {
        case 1:
            if ($level >= 160) {
                $status = false;
            }
        case 2:
            if ($level >= 160) {
                $status = false;
            }
        case 3:
            if ($level >= 120) {
                $status = false;
            }
        case 4:
            if ($level >= 160) {
                $status = false;
            }
        case 5:
            $need = $level * 1e3;
            $type = 'gold';
            if ($user_level < $level) {
                $status = false;
            }
            
            if ($level >= 160) {
                $status = false;
            }
            break;
        case 6:
            $need = tru_pt($level * 1e4, 50);
            $type = 'gold';
            if ($user_level < 80) {
                $status = false;
            } 
            
            if ($level >= 20) {
                $status = false;
            }
            break;
        case 7:
            $need = tru_pt($level + 1, 50);
            $type = 'ruby';
            if ($user_level < $level) {
                $status = false;
            } 
            
            if ($level >= 160) {
                $status = false;
            }
            break;
        case 8:
            $need = tru_pt($level - 25, 50);
            $type = 'ruby';
            
            if ($level >= 120) {
                $status = false;
            }
            break;
        case 9:
            $need = pow(2, $level - 60) * 1e5 > 1e8 ? 1e8 : pow(2, $level - 60) * 1e5;
            $type = 'gold';
            
            if ($level >= 100) {
                $status = false;
            }
            
            break;
        default:
            $need = false;
            $type = false;
            $status = false;
    }
    
    return [
        'need' => $need,
        'type' => $type,
        'status' => $status
    ];
}

function upgrade_data_as_array($up_data) {
    return explode(":", $up_data);
}

function upgrade_data_as_data($up_array) {
    return implode(':', $up_array);
}

function generate_char_stage($stage, $owner) {
    global $default_chars, $two_stars, $three_stars, $four_stars, $five_stars, $six_stars;
    
    $stage = intval($stage);
    
    if ($stage % 5 == 0) {
        if ($stage <= 15) {
            $generate = $default_chars[rand(0, count($default_chars) - 1)];
            $star = 1;
        } else if ($stage <= 35) {
            $generate = $two_stars[rand(0, count($two_stars) - 1)];
            $star = 2;
        } else if ($stage <= 55) {
            $generate = $three_stars[rand(0, count($three_stars) - 1)];
            $star = 3;
        } else if ($stage <= 75) {
            $generate = $four_stars[rand(0, count($four_stars) - 1)];
            $star = 4;
        } else if ($stage == 80) {
            $generate = $five_stars[rand(0, count($five_stars) - 1)];
            $star = 5;
        } else if ($stage <= 95) {
            $generate = $four_stars[rand(0, count($four_stars) - 1)];
            $star = 4;
        } else if ($stage == 100) {
            $generate = 46; // goldman 5*
            $star = 5;
        } else {
            // tu tu roi tinh sau =))
            
            $generate = $default_chars[rand(0, count($default_chars) - 1)];
            $star = 1;
        }
        
        $send_mailbox = send_mailbox_char($generate, "Thưởng vượt qua stage ".$stage."!", $owner);
        
        if ($send_mailbox) {
            return [
                'char_base_id' => $generate,
                'star' => $star
            ];
        }
    }
    
    return false;
}

function send_mailbox_char($char_base_id, $description, $id) {
    global $conn;
    
    $created_at = date('Y-m-d h:i:s');
    $expired_at = date('Y-m-d h:i:s', strtotime($created_at. ' + 5 days'));
    
    $query = mysqli_query($conn, "INSERT INTO `mail` SET `created_at` = '$created_at', `expired_at` = '$expired_at', `description` = '$description', `type` = 'CHAR', `value` = $char_base_id, `user` = '$id'");
    
    if ($query) {
        return true;
    }
    
    return false;
}

function send_mailbox_item($option, $description, $id) {
    global $conn;
    
    $created_at = date('Y-m-d h:i:s');
    $expired_at = date('Y-m-d h:i:s', strtotime($created_at. ' + 5 days'));
    
    $query = mysqli_query($conn, "INSERT INTO `mail` SET `created_at` = '$created_at', `expired_at` = '$expired_at', `description` = '$description', `type` = 'ITEM', `value` = $option, `user` = '$id'");
    
    if ($query) {
        return true;
    }
    
    return false;
}

function get_current_storage($id) {
    global $conn;
    
    $q = mysqli_query($conn, "SELECT * FROM `users` WHERE `id` = '$id'");
    
    $r = mysqli_fetch_assoc($q);
    
    $u = $r['upgrade_data'];
    
    $u_r = upgrade_data_as_array($u);
    
    return intval($u_r[7]);
}

function count_user_chars($owner) {
    global $conn;
    
    $q = mysqli_query($conn, "SELECT * FROM `chars` WHERE `owner` = '$owner'");
    
    $r = mysqli_num_rows($q);
    
    return intval($r);
}

// gacha items

$base_items = [
    'casque' => [
        'f' => array(111, 112, 113),
        'e' => array(121, 122, 123),
        'd' => array(131, 132, 133),
        'c' => array(141, 142, 143),
        'b' => array(151, 152, 153),
        'a' => array(161, 162, 163),
        's' => array(171, 172, 173)
    ],
    'weapon' => [
        'f' => array(211, 212, 213),
        'e' => array(221, 222, 223),
        'd' => array(231, 232, 233),
        'c' => array(241, 242, 243),
        'b' => array(251, 252, 253),
        'a' => array(261, 262, 263),
        's' => array(271, 272, 273)
    ],
    'armor' => [
        'f' => array(311, 312, 313),
        'e' => array(321, 322, 323),
        'd' => array(331, 332, 333),
        'c' => array(341, 342, 343),
        'b' => array(351, 352, 353),
        'a' => array(361, 362, 363),
        's' => array(371, 372, 373)
    ],
    'shoes' => [
        'f' => array(411, 412, 413),
        'e' => array(421, 422, 423),
        'd' => array(431, 432, 433),
        'c' => array(441, 442, 443),
        'b' => array(451, 452, 453),
        'a' => array(461, 462, 463),
        's' => array(471, 472, 473)
    ]
];

function get_up_type_item($grade) {
    switch ($grade) {
        case 'f':
            return 'e';
        case 'e':
            return 'd';
        case 'd':
            return 'c';
        case 'c':
            return 'b';
        case 'b':
            return 'a';
        case 'a':
            return 's';
        default:
            return false;
    }
}

function get_item_upgrade_gold($grade) {
    switch ($grade) {
        case 'f':
            return 100000;
        case 'e':
            return 200000;
        case 'd':
            return 400000;
        case 'c':
            return 700000;
        case 'b':
            return 1100000;
        case 'a':
            return 1800000;
        default:
            return false;
    }
}

$item_gacha = [
    '1' => [
        'type' => 'ruby',
        'value' => 10,
        'item_list' => [
            $base_items['casque']['f'],
            $base_items['weapon']['f'],
            $base_items['armor']['f'],
            $base_items['shoes']['f']
        ]
    ],
    '2' => [
        'type' => 'ruby',
        'value' => 150,
        'item_list' => [
            'e' => [
                $base_items['weapon']['e'],
                $base_items['shoes']['e']
            ],
            'd' => [
                $base_items['weapon']['d'],
                $base_items['shoes']['d'],
            ],
            'c' => [
                $base_items['weapon']['c'],
                $base_items['shoes']['c'],
            ],
        ]
    ],
    '3' => [
        'type' => 'ruby',
        'value' => 150,
        'item_list' => [
            'e' => [
                $base_items['armor']['e'],
                $base_items['casque']['e'],
            ],
            'd' => [
                $base_items['armor']['d'],
                $base_items['casque']['d'],
            ],
            'c' => [
                $base_items['armor']['c'],
                $base_items['casque']['c'],
            ]
        ]
    ],
    '4' => [
        'type' => 'ruby',
        'value' => 800,
        'item_list' => [
            'e' => [
                $base_items['weapon']['e'],
                $base_items['shoes']['e']
            ],
            'd' => [
                $base_items['weapon']['d'],
                $base_items['shoes']['d'],
            ],
            'c' => [
                $base_items['weapon']['c'],
                $base_items['shoes']['c'],
            ],
            'b' => [
                $base_items['weapon']['b'],
                $base_items['shoes']['b'],
            ],
            'a' => [
                $base_items['weapon']['a'],
                $base_items['shoes']['a'],
            ],
            's' => [
                $base_items['weapon']['s'],
                $base_items['shoes']['s'],
            ],
        ]
    ],
    '5' => [
        'type' => 'ruby',
        'value' => 800,
        'item_list' => [
            'e' => [
                $base_items['armor']['e'],
                $base_items['casque']['e'],
            ],
            'd' => [
                $base_items['armor']['d'],
                $base_items['casque']['d'],
            ],
            'c' => [
                $base_items['armor']['c'],
                $base_items['casque']['c'],
            ],
            'b' => [
                $base_items['armor']['b'],
                $base_items['casque']['b'],
            ],
            'a' => [
                $base_items['armor']['a'],
                $base_items['casque']['a'],
            ],
            's' => [
                $base_items['armor']['s'],
                $base_items['casque']['s'],
            ],
        ]
    ]
];

$item_sub_options = [
    'AP' => [
        'f' => [ 'min' => 18, 'max' => 54 ],
        'e' => [ 'min' => 36, 'max' => 108 ],
        'd' => [ 'min' => 108, 'max' => 234 ],
        'c' => [ 'min' => 432, 'max' => 1296 ],
        'b' => [ 'min' => 2160, 'max' => 6480 ],
        'a' => [ 'min' => 12960, 'max' => 38880 ],
        's' => [ 'min' => 90720, 'max' => 272160 ],
    ],
    'PS' => [
        'f' => [ 'min' => 1, 'max' => 5 ],
        'e' => [ 'min' => 6, 'max' => 10 ],
        'd' => [ 'min' => 11, 'max' => 15 ],
        'c' => [ 'min' => 16, 'max' => 20 ],
        'b' => [ 'min' => 21, 'max' => 30 ],
        'a' => [ 'min' => 31, 'max' => 40 ],
        's' => [ 'min' => 41, 'max' => 50 ],
    ],
    'HP' => [
        'f' => [ 'min' => 100, 'max' => 300 ],
        'e' => [ 'min' => 200, 'max' => 600 ],
        'd' => [ 'min' => 600, 'max' => 1800 ],
        'c' => [ 'min' => 2400, 'max' => 7200 ],
        'b' => [ 'min' => 12e3, 'max' => 36e3 ],
        'a' => [ 'min' => 72e3, 'max' => 216e3 ],
        's' => [ 'min' => 504e3, 'max' => 1512e3 ],
    ],
    'SP' => [
        'f' => [ 'min' => 1, 'max' => 5 ],
        'e' => [ 'min' => 6, 'max' => 10 ],
        'd' => [ 'min' => 11, 'max' => 15 ],
        'c' => [ 'min' => 16, 'max' => 20 ],
        'b' => [ 'min' => 21, 'max' => 30 ],
        'a' => [ 'min' => 31, 'max' => 40 ],
        's' => [ 'min' => 41, 'max' => 50 ],
    ],
    'AD' => [
        'f' => [ 'min' => 15, 'max' => 30 ],
        'e' => [ 'min' => 31, 'max' => 60 ],
        'd' => [ 'min' => 61, 'max' => 100 ],
        'c' => [ 'min' => 101, 'max' => 140 ],
        'b' => [ 'min' => 141, 'max' => 180 ],
        'a' => [ 'min' => 181, 'max' => 240 ],
        's' => [ 'min' => 241, 'max' => 300 ],
    ],
    'MR' => [
        'f' => [ 'min' => 1, 'max' => 20 ],
        'e' => [ 'min' => 21, 'max' => 40 ],
        'd' => [ 'min' => 41, 'max' => 60 ],
        'c' => [ 'min' => 61, 'max' => 80 ],
        'b' => [ 'min' => 81, 'max' => 100 ],
        'a' => [ 'min' => 101, 'max' => 120 ],
        's' => [ 'min' => 121, 'max' => 140 ],
    ],
    'AS' => [
        'f' => [ 'min' => 4, 'max' => 4 ],
        'e' => [ 'min' => 5, 'max' => 5 ],
        'd' => [ 'min' => 6, 'max' => 6 ],
        'c' => [ 'min' => 7, 'max' => 7 ],
        'b' => [ 'min' => 8, 'max' => 8 ],
        'a' => [ 'min' => 9, 'max' => 9 ],
        's' => [ 'min' => 10, 'max' => 10 ],
    ],
];

$sell_item_num = [
    'f' => 5000,
    'e' => 10000,
    'd' => 15000,
    'c' => 25000,
    'b' => 40000,
    'a' => 80000,
    's' => 100000
];

// hard mode

function hard_mode_cal($stage) {
    return $stage / 20 - 1;
}

// PvP

$pvp_reward =  [
    [
        "f" => 1,
        "t" => 1,
        "rt" => "RUBY",
        "v" => 300,
    ],
    [
        "f" => 1,
        "t" => 1,
        "rt" => "CLOUD",
        "v" => 10,
    ],
    [
        "f" => 2,
        "t" => 2,
        "rt" => "RUBY",
        "v" => 200,
    ],
    [
        "f" => 2,
        "t" => 2,
        "rt" => "CLOUD",
        "v" => 5,
    ],
    [
        "f" => 3,
        "t" => 3,
        "rt" => "RUBY",
        "v" => 200,
    ],
    [
        "f" => 3,
        "t" => 3,
        "rt" => "CLOUD",
        "v" => 2,
    ],
    [
        "f" => 4,
        "t" => 5,
        "rt" => "RUBY",
        "v" => 200,
    ],
    [
        "f" => 6,
        "t" => 20,
        "rt" => "RUBY",
        "v" => 150,
    ],
    [
        "f" => 21,
        "t" => 50,
        "rt" => "RUBY",
        "v" => 100,
    ],
    [
        "f" => 51,
        "t" => 100,
        "rt" => "RUBY",
        "v" => 50,
    ],
    [
        "f" => 101,
        "t" => -1,
        "rt" => "RUBY",
        "v" => 20,
    ],
];
