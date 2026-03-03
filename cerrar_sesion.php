<?php
session_start();
session_unset();
session_destroy();

header("Location: pag_principal.php?cerrada=1");
exit();
?>
