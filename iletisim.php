<?php
include("admin/include/baglan.php");
include("admin/include/fonksiyonlar.php");
?>
<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <title>İletişim - <?=$ayar['site_title']?></title>
    <meta name="description" content="<?=$ayar['site_description']?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="manifest" href="site.webmanifest">

<link rel="apple-touch-icon" href="admin/resimler/<?=$ayar['favicon']?>">

<meta name="theme-color" content="#030303">

<link
    href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,500;0,700;1,300;1,500&family=Poppins:ital,wght@0,300;0,500;0,700;1,300;1,400&display=swap"
    rel="stylesheet">
<link href="./css/styles.css?537a1bbd0e5129401d28" rel="stylesheet">
<style>
        /* WhatsApp icon sabitleme */
        #whatsapp-icon {
            position: fixed ;
            bottom: 20px;
            left: 20px;
            z-index: 9999;
        }
        #whatsapp-icon img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
            transition: transform 0.2s;
        }
        #whatsapp-icon img:hover {
            transform: scale(1.1);
        }
    </style></head>

<body>
<?php include("inc/header.php");?>
    <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    
<ul class="breadcrumbs bg-light mb-4">
    <li class="breadcrumbs__item">
        <a href="./" class="breadcrumbs__url">
            <i class="fa fa-home"></i> Anasayfa</a>
    </li>
    
    <li class="breadcrumbs__item breadcrumbs__item--current">
        İletişim
    </li>
</ul>
                </div>
            </div>
        </div>
    </section>
  
    <section class="wrap__contact-form">
        <div class="container">
            <div class="row">
            <?php
            if($_POST){
					
					
					$iletisimekle=$db->prepare("insert into iletisim set adi=:adi,email=:email,telefon=:telefon,konu=:konu,mesaj=:mesaj,tarih=:tarih");
					$hemen=$iletisimekle->execute(array("adi"=>$_POST['adi'],"email"=>$_POST['email'],"telefon"=>$_POST['telefon'],"konu"=>$_POST['konu'],"mesaj"=>$_POST['mesaj'],"tarih"=>$_POST['tarih'],"tarih"=>$tarih));
					
					if($hemen){
					echo "eklendi";	
					}
					}
			?>
            
                <div class="col-md-8">
                <form method="post">
                    <h5>Bana Ulaşabilirsiniz</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group form-group-name">
                                <label>Ad Soyad  <span class="required"></span></label>
                                <input type="text" class="form-control" name="adi" required="">

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group form-group-name">
                                <label> email <span class="required"></span></label>
                                <input type="email" class="form-control" name="email" required="">

                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group form-group-name">
                                <label>Telefon <span class="required"></span></label>
                                <input type="text" class="form-control" name="telefon" required="">

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group form-group-name">
                                <label>Konu <span class="required"></span></label>
                                <input type="text" class="form-control" name="konu" required="">

                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>mesaj  </label>
                                <textarea class="form-control" rows="8" name="mesaj"></textarea>
                            </div>
                            <div class="form-group float-right mb-4">
                               <input type="submit" class="btn btn-primary" value="Gönder">
                            </div>
                        </div>
                    </div></form>
                </div>


                <div class="col-md-4">
                    <h5>İletişim Bilgileri </h5>
                    <div class="wrap__contact-form-office">
                        <ul class="list-unstyled">
                            <li>
                                <span>
                                    <i class="fa fa-home"></i>
                                </span>
<?=$iletisim['adres1']?>


                            </li>
                            <li>
                                <span>
                                    <i class="fa fa-phone"></i>
                                    <a href="tel:<?=$iletisim['telefon1']?>"><?=$iletisim['telefon1']?></a>
                                </span>

                            </li>
                            <li>
                                <span>
                                    <i class="fa fa-envelope"></i>
                                    <a href="mailto:<?=$iletisim['email1']?>"><?=$iletisim['email1']?></a>
                                </span>

                            </li>
                           
                        </ul>

                        <div class="social__media">
                            <h5>Sosyal Medya </h5>
                            <ul class="list-inline">

                                <li class="list-inline-item">
                                    <a href="#" class="btn btn-social rounded text-white facebook">
                                        <i class="fa fa-facebook"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="https://www.instagram.com/mehmetakturk07?igsh=cTYzdTA0MTYzNDAw" class="btn btn-social rounded text-white twitter">
                                        <i class="fa fa-instagram"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="https://wa.me/905325664370?text=Merhaba,%20bilgi%20almak%20istiyorum" class="btn btn-social rounded text-white whatsapp">
                                        <i class="fa fa-whatsapp"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="https://www.youtube.com/@mehmetakturk07" class="btn btn-social rounded text-white telegram">
                                        <i class="fa fa-youtube"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="#" class="btn btn-social rounded text-white linkedin">
                                        <i class="fa fa-twitter"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div style="display: flex; justify-content: center; margin: 20px 0;">
  <iframe
    src="https://www.google.com/maps?q=37.06622,37.38332&hl=tr&z=14&output=embed"
    width="1200"
    height="600"
    style="border:0; border-radius: 10px;"
    allowfullscreen
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"
    title="Gaziantep Konum Haritası">
  </iframe>
</div>



   <?php include("inc/footer.php");?>
 <!-- WhatsApp Icon -->
 <div id="whatsapp-icon">
        <a href="https://wa.me/905325664370?text=Merhaba,%20bilgi%20almak%20istiyorum" target="_blank">
            <img src="admin\resimler\WhatsApp_icon.webp" alt="WhatsApp ile İletişime Geç" />
        </a>
    </div>

    <a href="javascript:" id="return-to-top"><i class="fa fa-chevron-up"></i></a>

<script type="text/javascript" src="./js/index.bundle.js?537a1bbd0e5129401d28"></script></body>

</html>