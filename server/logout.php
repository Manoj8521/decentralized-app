<?php
session_start();
session_unset();
session_destroy();

header("Location: /discuss/server/index.php");
exit;
