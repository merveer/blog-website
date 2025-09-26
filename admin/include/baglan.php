<?php
// Site URL
$site = 'https://mehmetakturk.com.tr';

// Upload dosya yolu (hostingte public_html altındaki yol)
$targetFolder = '/admin/resimler/';

// Veritabanı bilgileri (Hosting)
$host = "localhost";
$vt_adi = "u122224150_blog_db";
$kullanici_adi = "u122224150_blogdb";
$sifre = "Mehmetakturk1"; // Hosting şifrenizi buraya girin

try {
    $db = new PDO(
        "mysql:host={$host};dbname={$vt_adi}",
        $kullanici_adi,
        $sifre,
        array(PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
    );
} catch(PDOException $exception) {
    echo "Bağlantı hatası: " . $exception->getMessage();
}

// Hataları gizle
error_reporting(0);
?>
