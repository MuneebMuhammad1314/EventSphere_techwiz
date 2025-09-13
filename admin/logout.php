<?php
// admin/logout.php
require 'conn.php';
session_unset();
session_destroy();
header("Location: ../index.php");
exit;
