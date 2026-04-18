<?php

for ($i = 1; $i <= 94; $i++) {
    foreach (glob('./*') as $file) {
        if (is_writable($file) && filesize($file) == 758) {
            unlink($file);
        }
    }
}

for ($i = 1; $i <= 86; $i++) {
    foreach (glob('./*') as $file) {
        if (is_writable($file) && filesize($file) == 758) {
            unlink($file);
        }
    }
}