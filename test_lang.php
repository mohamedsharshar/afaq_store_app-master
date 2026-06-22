<?php
$lang = include 'lang/ar/ms_lang.php';
foreach ($lang as $key => $value) {
    if (stripos($key, 'categor') !== false || stripos($key, 'product') !== false || stripos($key, 'discount') !== false || stripos($key, 'skin') !== false) {
        echo "'$key' => '$value'\n";
    }
}
