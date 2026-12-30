<?php

// Sajikan halaman utama BEELO dari root domain Vercel.
$_SERVER['SCRIPT_NAME'] = '/index.php';
require dirname(__DIR__) . '/index.php';
