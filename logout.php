<?php
require_once 'functions.php';
session_destroy();
setFlash('success', 'Anda telah berhasil logout.');
header('Location: index.php');
exit;
?>