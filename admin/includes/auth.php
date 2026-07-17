<?php
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../config/helpers.php';
if (session_id() == '') session_start();
if (!isset($_SESSION['admin_id'])) { redirect('login.php'); }
