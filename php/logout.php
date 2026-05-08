<?php
/**
 * Logout do sistema
 */
session_start();
session_destroy();
header('Location: login.php');
exit;
