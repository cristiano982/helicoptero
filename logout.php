<?php
require 'config.php';

if (isset($_GET['sair'])) {
    session_destroy();
}
