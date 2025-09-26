
<?php
include("admin/include/baglan.php");
include("admin/include/fonksiyonlar.php");
$arama=$_GET['arama'];
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <title><?=$arama?> - <?=$ayar['site_title']?></title>
    <meta name="description" content="<?=$ayar['site_description']?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="manifest" href="site.webmanifest">
<link rel="apple-touch-icon" href="admin/resimler/<?=$ayar['favicon']?>">

<meta name="theme-color" content="#030303">
<link
    href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,500;0,700;1,300;1,500&family=Poppins:ital,wght@0,300;0,500;0,700;1,300;1,400&display=swap"
    rel="stylesheet">
<link href="./css/styles.css?537a1bbd0e5129401d28" rel="stylesheet"></head>

<body>
<?php include("inc/header.php");?>
    <section class="bg-light">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="wrap__search-result">
                        <div class="wrap__search-result-keyword">
                            <h2>
                               Aranan Kelime:
                                <span class="text-primary">
                                    "<?=$arama?>"
                                </span>
                          
                            </h2>
                        </div>
                    </div>
                 <?php
                 $aramacek=$db->query("select * from urunler where adi like '%$arama%'")->fetchAll(PDO::FETCH_ASSOC);
				 foreach($aramacek as $aramalar){
				 ?>
<div class="card__post card__post-list card__post__transition mt-30">
    <div class="row ">
        <div class="col-md-5">
            <div class="card__post__transition">
                <a href="<?=$aramalar['seo']?>">
                    <img src="admin/resimler/<?=$aramalar['resim']?>" class="img-fluid w-100" alt="<?=$aramalar['adi']?>">
                </a>
            </div>
        </div>
        <div class="col-md-7 my-auto pl-0">
            <div class="card__post__body ">
                <div class="card__post__content  ">
                  
                    <div class="card__post__author-info mb-2">
                        <ul class="list-inline">
                            <li class="list-inline-item">
                                <span class="text-primary">
                                 <?=$ayar['site_title']?>
                                </span>
                            </li>
                            <li class="list-inline-item">
                                <span class="text-dark text-capitalize">
                                   <?=$aramalar['eklenme_tarihi']?>
                                </span>
                            </li>

                        </ul>
                    </div>
                    <div class="card__post__title">
                        <h5>
                            <a href="<?=$aramalar['seo']?>">
                               <?=$aramalar['adi']?>
                            </a>
                        </h5>
                        <p class="d-none d-lg-block d-xl-block mb-0">
                        <?=$aramalar['onaciklama']?>
                        </p>

                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
<?php }?>


                    
                </div>
            </div>
    </section>


    <?php include("inc/footer.php");?>


    <a href="javascript:" id="return-to-top"><i class="fa fa-chevron-up"></i></a>

<script type="text/javascript" src="./js/index.bundle.js?537a1bbd0e5129401d28"></script></body>

</html>