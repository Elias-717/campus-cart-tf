<?php
require_once __DIR__ . "/../app/config/db.php";

$db = DB::connect();
echo "DB Connected ✅";
