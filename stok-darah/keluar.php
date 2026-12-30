<?php
require 'fungsi.php';

$_SESSION = [];
session_destroy();
pindah('login.php');
