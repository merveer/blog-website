<?php
include("admin/include/baglan.php");
include("admin/include/fonksiyonlar.php");
$seo = $_GET['seo'];

if($sayfalar=$db->query("select * from sayfalar where seo='$seo' and tur='sayfalar'")->fetch(PDO::FETCH_ASSOC)){
	$id = $sayfalar['id'];
}else if($urunler=$db->query("select * from urunler where seo='$seo' and tur='urunler'")->fetch(PDO::FETCH_ASSOC)){
	$id = $urunler['id'];	
	
	
$idd=$urunler["id"];
$ip=$_SERVER["REMOTE_ADDR"];


	
		$urun_id=$urunler["id"];
	
		
		$hitsayisi=$urunler["hit"]+1;
		
		
		$artir = $db->prepare("UPDATE urunler SET
		hit = :hit
		WHERE id = :id");
		$update = $artir->execute(array(
			 "hit" => $hitsayisi,
			 "id" => $idd
		));
		
	
	$katid=$urunler['kategori'];
	$katsec=$db->query("select * from urun_kategori where id='$katid'")->fetch(PDO::FETCH_ASSOC);
}else if($urun_kategori=$db->query("select * from urun_kategori where seo='$seo' and tur='urun_kategori'")->fetch(PDO::FETCH_ASSOC)){
	$id = $urun_kategori['id'];	
	
}
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <title><?=$sayfalar['adi']?><?=$urunler['adi']?><?=$urun_kategori['adi']?> - <?=$ayar['site_title']?></title>
    <meta name="description" content="<?=$sayfalar['onaciklama']?><?=$urunler['onaciklama']?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="manifest" href="site.webmanifest">
<link rel="apple-touch-icon" href="admin/resimler/<?=$ayar['site_title']?>">

<meta name="theme-color" content="#030303">
<link
    href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,500;0,700;1,300;1,500&family=Poppins:ital,wght@0,300;0,500;0,700;1,300;1,400&display=swap"
    rel="stylesheet">
<link href="css/styles.css?537a1bbd0e5129401d28" rel="stylesheet"></head>

<body>
<?php include("inc/header.php");?>

                   

                 

                    <?php
                    if($sayfalar['adi']!=''){
						include('inc/sayfadetay.php');
					}else if($urunler['adi']!=''){
						include('inc/blogdetay.php');
					}else if($urun_kategori['adi']!=''){
						include('inc/kategoridetay.php');
					}
					?>



    <?php include("inc/footer.php");?>


    <a href="javascript:" id="return-to-top"><i class="fa fa-chevron-up"></i></a>

<script type="text/javascript" src="./js/index.bundle.js?537a1bbd0e5129401d28"></script></body>

</html>