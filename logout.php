<?php
session_start(); // Mevcut oturumu bul
session_unset(); // Tüm oturum değişkenlerini temizle
session_destroy(); // Oturumu tamamen yok et

// Kullanıcıyı tekrar giriş sayfasına yönlendir
header("Location: index.php");
exit();
?>