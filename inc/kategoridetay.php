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
        <?=$urun_kategori['adi']?>
    </li>
</ul>
                </div>

            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <aside class="wrapper__list__article ">
                        <h4 class="border_section"> <?=$urun_kategori['adi']?></h4>

                        <div class="row">
                             <?php
            $limit = 12;

$query = $db->prepare("SELECT * FROM urunler where durum='on' and kategori='$id'");
$query->execute();

$total_results = $query->rowCount();
$total_pages = ceil($total_results / $limit);

if (isset($_GET["page"])) {
    $page = $_GET["page"];
} else {
    $page = 1;
}

$starting_limit = (($page ) * $limit);
$sec=$db->query("SELECT * FROM urunler where kategori='$id' ORDER BY id DESC LIMIT $starting_limit,$limit",PDO::FETCH_ASSOC);
if($sec->rowCount()){foreach($sec as $sonuc){
	
			?>


                            <div class="col-md-6">
                           
<div class="article__entry">
    <div class="article__image">
        <a href="<?=$sonuc['seo']?>">
            <img src="admin/resimler/<?=$sonuc['resim']?>" alt="<?=$sonuc['adi']?>" class="img-fluid">
        </a>
    </div>
    <div class="article__content">
        <div class="article__category">
            <?=$urun_kategori['adi']?>
        </div>
        <ul class="list-inline">
            <li class="list-inline-item">
                <span class="text-primary">
                   <?=$ayar['site_title']?>
                </span>
            </li>
            <li class="list-inline-item">
                <span class="text-dark text-capitalize">
                   <?=$sonuc['eklenme_tarihi']?>
                </span>
            </li>

        </ul>
        <h5>
            <a href="<?=$sonuc['seo']?>">
                <?=$sonuc['adi']?>
            </a>
        </h5>
        <p>
        <?=$sonuc['onaciklama']?>
        </p>
        <a href="<?=$sonuc['seo']?>" class="btn btn-outline-primary mb-4 text-capitalize"> İnceleyin</a>
    </div>
</div>

                            </div>
                            
                            <?php } }?>
                        </div>

                    </aside>

                </div>
                <div class="col-md-4">
                    <div class="sidebar-sticky">
                        <aside class="wrapper__list__article ">
                            <h4 class="border_section">Popüler Yazılar</h4>
                            <div class="wrapper__list__article-small">
                            
                            <?php
                            $kategoriblogcek=$db->query("select * from urunler where kategori='$id' order by rand() limit 5")->fetchAll(PDO::FETCH_ASSOC);
							foreach($kategoriblogcek as $kategoriblog){
							?>
                                <div class="mb-3">
                                 
<div class="card__post card__post-list">
    <div class="image-sm">
        <a href="<?=$kategoriblog['seo']?>">
            <img src="admin/resimler/<?=$kategoriblog['resim']?>" class="img-fluid" alt="<?=$kategoriblog['adi']?>">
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
                            <?=$kategoriblog['eklenme_tarihi']?>
                        </span>
                    </li>

                </ul>
            </div>
            <div class="card__post__title">
                <h6>
                    <a href="<?=$kategoriblog['seo']?>">
                       <?=$kategoriblog['adi']?>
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

                <div class="clearfix"></div>
            </div>
          
<div class="pagination-area">
    <div class="pagination wow fadeIn animated" data-wow-duration="2s" data-wow-delay="0.5s"
        style="visibility: visible; animation-duration: 2s; animation-delay: 0.5s; animation-name: fadeIn;">
       <?php
            $url=$_GET['page'];
            ?>   <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a <?php if($url==$i){?> class="active" <?php }?> href="?page=<?= $i ?>">
            <?= $i ?>
        </a>
        <?php endfor; ?>
    </div>
</div>
        </div>
    </section>