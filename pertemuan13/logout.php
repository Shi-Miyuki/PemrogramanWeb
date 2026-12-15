<?php
include_once("helpers.php");

mulai_session();
session_unset();
session_destroy();

header("Location: index.php?pesan=logout");
exit;
