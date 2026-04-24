<?php
require_once '../config.php';
session_destroy();
redirect('/eduquiz/auth/login.php');
