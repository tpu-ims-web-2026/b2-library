<?php
require 'includes/functions.php';

$_SESSION = [];
session_regenerate_id(true);

flash('success', 'You are logged out.');
redirect('index.php');
