<?php
session_start();
unset($_SESSION['selected_siswa']);
header("Location: input_nilai.php?status=reset_siswa");
exit;
