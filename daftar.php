<?php
require_once 'config/config.php';

// Redirect legacy route to unified register page
header('Location: register.php', true, 301);
exit();
