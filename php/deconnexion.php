<?php
session_start();
session_destroy();
header("Location: ../enseignant/login.php");
exit();