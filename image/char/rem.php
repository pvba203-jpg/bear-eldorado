<?php

for ($i = 1; $i <= 94; $i++) {
    foreach (glob('ally_'.$i.'/*') as $file) {
        if (is_writable($file) && filesize($file) == 758 || filesize($file) == 0) {
            unlink($file);
        }
    }
}

for ($i = 1; $i <= 86; $i++) {
    foreach (glob('enemy_'.$i.'/*') as $file) {
        if (is_writable($file) && filesize($file) == 758 || filesize($file) == 0) {
            unlink($file);
        }
    }
}