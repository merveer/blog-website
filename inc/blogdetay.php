<section class="pb-80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                
<ul class="breadcrumbs bg-light mb-4">
    <li class="breadcrumbs__item">
        <a href="./" class="breadcrumbs__url">
            <i class="fa fa-home"></i> Anasayfa</a>
    </li>
    <li class="breadcrumbs__item">
        <a href="<?=$katsec['seo']?>" class="breadcrumbs__url"><?=$katsec['adi']?></a>
    </li>
    <li class="breadcrumbs__item breadcrumbs__item--current">
    <?=$urunler['adi']?>
    </li>
</ul>
                   
                </div>
                     <div class="col-md-8">
 
<div class="wrap__article-detail">
    <div class="wrap__article-detail-title">
        <h1>
          <?=$urunler['adi']?>
        </h1>
        <h3>
             <?=$urunler['onaciklama']?>
        </h3>
    </div>
    <hr>
    <div class="wrap__article-detail-info">
        <ul class="list-inline">
            <li class="list-inline-item">
                <figure class="image-profile">
                    <img src="admin/resimler/<?=$ayar['favicon']?>" alt="">
                </figure>
            </li>
            <li class="list-inline-item">

                <span>
                    Yazar
                </span>
                <a href="#">
                    <?=$ayar['site_title']?>,
                </a>
            </li>
            <li class="list-inline-item">
                <span class="text-dark text-capitalize ml-1">
                    <?=$urunler['eklenme_tarihi']?>
                </span>
            </li>
            <li class="list-inline-item">
                <span class="text-dark text-capitalize">
                   
                </span>
                <a href="<?=$katsec['seo']?>">
                 <?=$katsec['adi']?>
                </a>


            </li>
        </ul>
    </div>

    <div class="wrap__article-detail-image mt-4">
        <figure>
            <img src="admin/resimler/<?=$urunler['resim']?>" alt="<?=$urunler['adi']?>" class="img-fluid">
        </figure>
    </div>
    <div class="wrap__article-detail-content">
        <div class="total-views">
            <div class="total-views-read">
                <?=$urunler['hit']?>
                <span>
                    okundu
                </span>
            </div>

            <?php
$currentURL = "https://".$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']; 
$postTitle = $yazi['baslik']; // Yazının başlığı buradan geliyor varsayalım
?>
            <ul class="list-inline">
    <span class="share">Paylaş:</span>
    
    <!-- Facebook -->
    <li class="list-inline-item">
        <a class="btn btn-social-o facebook" href="https://www.facebook.com/sharer/sharer.php?u=<?=urlencode($currentURL)?>" target="_blank">
            <i class="fa fa-facebook-f"></i>
            <span>facebook</span>
        </a>
    </li>
    
    <!-- Twitter -->
    <li class="list-inline-item">
        <a class="btn btn-social-o twitter" href="https://twitter.com/intent/tweet?text=<?=urlencode($postTitle)?>&url=<?=urlencode($currentURL)?>" target="_blank">
            <i class="fa fa-twitter"></i>
            <span>twitter</span>
        </a>
    </li>
    
    <!-- WhatsApp -->
    <li class="list-inline-item">
        <a class="btn btn-social-o whatsapp" href="https://api.whatsapp.com/send?text=<?=urlencode($postTitle.' '.$currentURL)?>" target="_blank">
            <i class="fa fa-whatsapp"></i>
            <span>whatsapp</span>
        </a>
    </li>
    
    <!-- Telegram -->
    <li class="list-inline-item">
        <a class="btn btn-social-o telegram" href="https://t.me/share/url?url=<?=urlencode($currentURL)?>&text=<?=urlencode($postTitle)?>" target="_blank">
            <i class="fa fa-telegram"></i>
            <span>telegram</span>
        </a>
    </li>
    
    <!-- LinkedIn -->
    <li class="list-inline-item">
        <a class="btn btn-linkedin-o linkedin" href="https://www.linkedin.com/shareArticle?mini=true&url=<?=urlencode($currentURL)?>&title=<?=urlencode($postTitle)?>" target="_blank">
            <i class="fa fa-linkedin"></i>
            <span>linkedin</span>
        </a>
    </li>
</ul>
        </div>
        <p class="has-drop-cap-fluid">
           <?=$urunler['aciklama']?>
        </p>

     


    </div>


</div>
                 
<div class="blog-tags">
    <ul class="list-inline">
        <li class="list-inline-item">
            <i class="fa fa-tags">
            </i>
        </li>
        <li class="list-inline-item">
            <a href="#">
                 <?=$urunler['etiket']?>
            </a>
        </li>
      
    </ul>
</div>
     <?php
     $kisisel=$db->query("select * from sayfalar where seo='hakkimda'")->fetch(PDO::FETCH_ASSOC);
	 ?>              
<div class="wrap__profile">
    <div class="wrap__profile-author">
        <figure>
            <img src="admin/resimler/<?=$kisisel['resim']?>" alt="<?=$kisisel['adi']?>" class="img-fluid rounded-circle">
        </figure>
        <div class="wrap__profile-author-detail">
            <div class="wrap__profile-author-detail-name">Yazar</div>
            <h4><?=$kisisel['onaciklama']?></h4>
            <p><?=$kisisel['aciklama']?></p>
            <ul class="list-inline">
                <li class="list-inline-item">
                    <a href="#" class="btn btn-social btn-social-o facebook ">
                        <i class="fa fa-facebook"></i>
                    </a>
                </li>
                <li class="list-inline-item">
                    <a href="#" class="btn btn-social btn-social-o twitter ">
                        <i class="fa fa-twitter"></i>
                    </a>
                </li>
                <li class="list-inline-item">
                    <a href="#" class="btn btn-social btn-social-o instagram ">
                        <i class="fa fa-instagram"></i>
                    </a>
                </li>
                <li class="list-inline-item">
                    <a href="#" class="btn btn-social btn-social-o telegram ">
                        <i class="fa fa-telegram"></i>
                    </a>
                </li>
                <li class="list-inline-item">
                    <a href="#" class="btn btn-social btn-social-o linkedin ">
                        <i class="fa fa-linkedin"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
                   
<div id="comments" class="comments-area">
    <h3 class="comments-title">Yorumlar:</h3>

    <ol class="comment-list">
        
<?php
$yorumcek=$db->query("select * from urunyorumlari where urunid='$id' and durum='on'")->fetchAll(PDO::FETCH_ASSOC);
foreach($yorumcek as $yorum){
?>
        <li class="comment">
            <aside class="comment-body">
                <div class="comment-meta">
                    <div class="comment-author vcard">
                        <img src="admin/resimler/<?=$ayar['favicon']?>" class="avatar" alt="<?=$yorum['adi']?>">
                        <b class="fn"><?=$yorum['adi']?></b>
                        <span class="says">says:</span>
                    </div>

                    <div class="comment-metadata">
                        <a href="#">
                            <span><?=$yorum['tarih']?></span>
                        </a>
                    </div>
                </div>

                <div class="comment-content">
                    <p><?=$yorum['yorum']?></p>
                </div>

               
            </aside>
        </li>
        <?php }?>
    </ol>

    <div class="comment-respond">
        <h3 class="comment-reply-title">Yorum Yazabilirsiniz.</h3>

<?php
if($_POST['yorum-ekle']){
$yorumekle=$db->prepare("insert into urunyorumlari set yorum=:yorum,ad=:ad,email=:email,website=:website,urunid=:urunid,tarih=:tarih,durum=:durum");
$hemen=$yorumekle->execute(array("ad"=>$_POST['adsoyad'],"yorum"=>$_POST['yorum'],"email"=>$_POST['email'],"website"=>$_POST['website'],"tarih"=>$tarih,"durum"=>"0","urunid"=>$id));
if($hemen){
echo "yorum eklendi";
}
}
?>
        <form class="comment-form" method="post">
            <p class="comment-notes">
                <span id="email-notes">Mail adresiniz gizli kalacaktır.</span>
                Lütfen bütün alanları doldurun.
                <span class="required">*</span>
            </p>
            <p class="comment-form-comment">
                <label for="comment">Yorumunuz</label>
                <textarea name="yorum" id="comment" cols="45" rows="5" maxlength="65525"
                    required="required"></textarea>
            </p>
            <p class="comment-form-author">
                <label>Ad Soyad <span class="required">*</span></label>
                <input type="text" id="author" name="adsoyad" required="required">
            </p>
            <p class="comment-form-email">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" required="required">
            </p>
            <p class="comment-form-url">
                <label for="url">Website</label>
                <input type="url" id="url" name="website">
            </p>
            
            <p class="form-submit">
                <input type="submit" name="yorum-ekle" id="submit" class="submit" value="Yorum Ekle">
            </p>
        </form>
    </div>
    <br>
</div>

                    <div class="clearfix"></div>

                    <div class="related-article">
                        <h4>
                            Benzer Bloglar
                        </h4>

                        <div class="article__entry-carousel-three">
                        <?php
                        $benzerblogcek=$db->query("select * from urunler where durum='on' and kategori='$katid'")->fetchAll(PDO::FETCH_ASSOC);
						foreach($benzerblogcek as $benzerblog){
						?>
                            <div class="item">
<div class="article__entry">
    <div class="article__image">
        <a href="<?=$benzerblog['seo']?>">
            <img src="admin/resimler/<?=$benzerblog['resim']?>" alt="<?=$benzerblog['adi']?>" class="img-fluid">
        </a>
    </div>
    <div class="article__content">
        <ul class="list-inline">
            <li class="list-inline-item">
                <span class="text-primary">
                    <?=$ayar['site_title']?>
                </span>
            </li>
            <li class="list-inline-item">
                <span>
                    <?=$benzerblog['eklenme_tarihi']?>
                </span>
            </li>

        </ul>
        <h5>
            <a href="<?=$benzerblog['seo']?>">
               <?=$benzerblog['adi']?>
            </a>
        </h5>

    </div>
</div>
                            </div>
                          <?php }?>  
                            
                            
                            
                        </div>
                    </div>

                </div>
                <div class="col-md-4">
                    <div class="sticky-top">
                        <aside class="wrapper__list__article ">
                           
                            <div class="wrapper__list__article-small">
                              <?php
                              $detayblogcek=$db->query("select * from urunler where kategori='$katid' limit 5")->fetchAll(PDO::FETCH_ASSOC);
							  foreach($detayblogcek as $detayblog){
							  ?>
                                <div class="mb-3">
                                  
<div class="card__post card__post-list">
    <div class="image-sm">
        <a href="<?=$detayblog['seo']?>">
            <img src="admin/resimler/<?=$detayblog['resim']?>" class="img-fluid" alt="<?=$detayblog['adi']?>">
        </a>
    </div>


    <div class="card__post__body ">
        <div class="card__post__content">

            <div class="card__post__author-info mb-2">
                <ul class="list-inline">
                    <li class="list-inline-item">
                        <span class="text-primary">
                            <?=$ayar['site_title']?>
                        </span>
                    </li>
                    <li class="list-inline-item">
                        <span class="text-dark text-capitalize">
                           <?=$detayblog['eklenme_tarihi']?>
                        </span>
                    </li>

                </ul>
            </div>
            <div class="card__post__title">
                <h6>
                    <a href="<?=$detayblog['seo']?>">
                       <?=$detayblog['adi']?>
                    </a>
                </h6>
           

            </div>

        </div>


    </div>
</div>
                                </div>

<?php }?>
                            </div>
                        </aside>
<aside class="wrapper__list__article">
                                <h4 class="border_section">Sosyal Medya </h4>
                               
<div class="wrap__social__media">
    <a href="<?=$sosyal['facebook']?>" target="_blank">
        <div class="social__media__widget facebook">
            <span class="social__media__widget-icon">
                <i class="fa fa-facebook"></i>
            </span>
            <span class="social__media__widget-counter">
             
             
            </span>
            <span class="social__media__widget-name">
                Beğen
            </span>
        </div>
    </a>
    <a href="<?=$sosyal['twitter']?>" target="_blank">
        <div class="social__media__widget twitter">
            <span class="social__media__widget-icon">
                <i class="fa fa-twitter"></i>
            </span>
            <span class="social__media__widget-counter">
             
            </span>
            <span class="social__media__widget-name">
                Takip Et
            </span>
        </div>
    </a>
    <a href="<?=$sosyal['youtube']?>" target="_blank">
        <div class="social__media__widget youtube">
            <span class="social__media__widget-icon">
                <i class="fa fa-youtube"></i>
            </span>
            <span class="social__media__widget-counter">
                
            </span>
            <span class="social__media__widget-name">
                Abone Ol
            </span>
        </div>
    </a>

</div>
                            </aside>
                        <aside class="wrapper__list__article">
                            <h4 class="border_section">Etiketler</h4>
                                                           <div class="blog-tags p-0">
    <ul class="list-inline">
<?php
$etiketcek=$db->query("select * from urunler where durum='on' order by sira asc")->fetchAll(PDO::FETCH_ASSOC);
foreach($etiketcek as $etiket){
?>
        <li class="list-inline-item">
            <a href="#">
                #<?=$etiket['etiket']?>
            </a>
        </li>
       <?php }?>

    </ul>
</div>
                        </aside>

                        <aside class="wrapper__list__article">
                            <h4 class="border_section">Abone Ol</h4>
                      
<div class="widget__form-subscribe bg__card-shadow">
    <h6>
        Bildirim Almak İçin Abone Olabilirsiniz.
    </h6>
    <p><small>Sadece Email Adresiniz Yeterlidir.</small></p>
    <div class="input-group ">
        <?php
        if($_POST['aboneol']){
            
            $aboneol=$db->prepare("insert into aboneol set email=:email,ip=:ip,tarih=:tarih");
            $hemen=$aboneol->execute(array("email"=>$_POST['email'],"ip"=>$ip,"tarih"=>$tarih));
            if($hemen){
                echo "abone olundu";
            }
        }
        ?>
        <form method="post">
        <input type="text" class="form-control" name="email" placeholder="Email ">
        <div class="input-group-append">
            <input type="submit" class="btn btn-primary" name="aboneol" value="Abone Ol">
        </div>
        
        </form>
    </div>
</div>
                        </aside>

                        <aside class="wrapper__list__article">
                            <h4 class="border_section">Reklam Alanı</h4>
                                  <?=$iletisim['yanreklam']?>
                        </aside>

                    </div>
                </div>
                
            </div>
        </div>
    </section>