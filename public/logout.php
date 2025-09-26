<?php
require __DIR__ . '/../auth.php'; session_destroy(); redirect('login.php');
