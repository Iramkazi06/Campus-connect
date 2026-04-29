<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/auth.php';

lf_logout_user();
lf_set_flash('success', 'Logged out.');
lf_redirect('auth/login.php');

