<div class="loading-container">
    <div class="h-100 d-flex align-items-center justify-content-center">
        <ul class="list-unstyled">
            <li>
                <img src="admin/resimler/<?=$ayar['logo']?>" alt="Alternate Text" height="100" />

            </li>
            <li>

                <div class="spinner">
                    <div class="rect1"></div>
                    <div class="rect2"></div>
                    <div class="rect3"></div>
                    <div class="rect4"></div>
                    <div class="rect5"></div>

                </div>

            </li>
            <li>
                <p>Loading</p>
            </li>
        </ul>
    </div>
</div>

    <header class="bg-light">
   
        <div class="topbar d-none d-sm-block">
    <div class="container ">
        <div class="row">
            <div class="col-sm-12 col-md-5">
                <div class="topbar-left">
                    <div class="topbar-text">
                        <?=$tarih?>
                    </div>
                </div>
            </div>
            <div class="col-sm-12 col-md-7">
                <div class="list-unstyled topbar-right">
                   
                    <ul class="topbar-sosmed">
                        <li>
                            <a href="<?=$ayar['facebook']?>" target="_blank"><i class="fa fa-facebook"></i></a>
                        </li>
                        <li>
                            <a href="<?=$ayar['twitter']?>" target="_blank"><i class="fa fa-twitter"></i></a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/mehmetakturk07?igsh=cTYzdTA0MTYzNDAw" target="_blank"><i class="fa fa-instagram"></i></a>
                        </li>
                         <li>
                            <a href="https://wa.me/905325664370?text=Merhaba,%20bilgi%20almak%20istiyorum" target="_blank"><i class="fa fa-whatsapp"></i></a>
                        </li>
                         <li>
                            <a href="https://www.youtube.com/@mehmetakturk07" target="_blank"><i class="fa fa-youtube"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
   
<div class="navigation-wrap navigation-shadow bg-white">
    <nav class="navbar navbar-hover navbar-expand-lg navbar-soft">
        <div class="container">
            <div class="offcanvas-header">
                <div data-toggle="modal" data-target="#modal_aside_right" class="btn-md">
                    <span class="navbar-toggler-icon"></span>
                </div>
            </div>
            <figure class="mb-0 mx-auto">
                <a href="./">
                    <img src="admin/resimler/<?=$ayar['logo']?>" alt="<?=$ayar['site_title']?>" class="img-fluid logo" width="200">
                </a>
            </figure>

            <div class="collapse navbar-collapse justify-content-between" id="main_nav99">
                <ul class="navbar-nav ml-auto ">
                    <li class="nav-item dropdown">
                        <a class="nav-link active"  href="./" > Anasayfa </a>
                      
                    </li>
               

                    <li class="nav-item dropdown">
                        <a class="nav-link active dropdown-toggle" href="#" data-toggle="dropdown">Hakkımda </a>
                        <ul class="dropdown-menu dropdown-menu-left">
                         <?php
                         $headerkurcek=$db->query("select * from sayfalar where durum='on' order by sira asc")->fetchAll(PDO::FETCH_ASSOC);
						 foreach($headerkurcek as $headerkur){
						 ?>
                            <li><a class="dropdown-item" href="<?=$headerkur['seo']?>"> <?=$headerkur['adi']?></a></li>
<?php }?>
                        </ul>
                    </li>

                    <li class="nav-item dropdown has-megamenu">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown"> Son Eklenenler </a>
                        <div class="dropdown-menu animate fade-down megamenu mx-auto" role="menu">
                            <div class="container wrap__mobile-megamenu">
                                <div class="col-megamenu">
                                    <h5 class="title">Son Dakika </h5>
                                    <hr>
                                   
                                    <div class="popular__news-header-carousel">

                                        <div class="top__news__slider">
                                        <?php
                                        $sondakikacek=$db->query("select * from urunler where durum='on' order by id desc limit 10")->fetchAll(PDO::FETCH_ASSOC);
										foreach($sondakikacek as $sondakika){
										?>
                                            <div class="item">
                                              
<div class="article__entry">
    <div class="article__image">
        <a href="<?=$sondakika['seo']?>">
            <img src="admin/resimler/<?=$sondakika['resim']?>" alt="<?=$sondakika['adi']?>" class="img-fluid">
        </a>
    </div>
    <div class="article__content">
        <ul class="list-inline">
            <li class="list-inline-item">
                <span class="text-primary">
                   <?=$ayar['site_title']?>
                </span>,
            </li>

            <li class="list-inline-item">
                <span>
                    <?=$sondakika['eklenme_tarihi']?>
                </span>
            </li>
        </ul>
        <h5>
            <a href="<?=$sondakika['seo']?>">
                <?=$sondakika['adi']?>
            </a>
        </h5>
    </div>
</div>
                                            </div>
                                          <?php }?>  
                                            
                                            
                                            
                                        </div>

                                    </div>
                                </div> 
                            </div>
                        </div> 
                    </li>
                  
                    <li class="nav-item"><a class="nav-link" href="iletisim"> İletişim </a></li>
                </ul>


  
                <ul class="navbar-nav ">
                    <li class="nav-item search hidden-xs hidden-sm "> <a class="nav-link" href="#">
                            <i class="fa fa-search"></i>
                        </a>
                    </li>
                </ul>
               
                <div class="top-search navigation-shadow">
                    <div class="container">
                        <div class="input-group ">
                            <form action="arama.php">

                                <div class="row no-gutters mt-3">
                                    <div class="col">
                                        <input class="form-control border-secondary border-right-0 rounded-0"
                                            type="search" value="" name="arama" placeholder="Search " id="example-search-input4">
                                    </div>
                                    <div class="col-auto">
                                           <button type="submit" class="btn btn-outline-secondary border-left-0 rounded-0 rounded-right">
                <i class="fa fa-search"></i>
            </button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
              
            </div>
        </div>
    </nav>
</div>

<div id="modal_aside_right" class="modal fixed-left fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-aside" role="document">
      
        <div class="modal-content">  <form action="arama.php">
            <div class="modal-header">
                <div class="widget__form-search-bar  ">
    <div class="row no-gutters">
   
        <div class="col">
            <input class="form-control border-secondary border-right-0 rounded-0" value="" name="arama" placeholder="...">
        </div>
        <div class="col-auto">
            <button class="btn btn-outline-secondary border-left-0 rounded-0 rounded-right">
                <i class="fa fa-search"></i>
            </button>
        </div>
    
    </div>
</div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>    </form>
            <div class="modal-body">
                <nav class="list-group list-group-flush">
                    <ul class="navbar-nav ">
                        <li class="nav-item dropdown">
                            <a class="nav-link active text-dark" href="./" > Anasayfa
                            </a>
                           
                        </li>
                <?php
                $mobilkatcek=$db->query("select * from urun_kategori where durum='on' order by sira asc")->fetchAll(PDO::FETCH_ASSOC);
				foreach($mobilkatcek as $mobilkat){
				?>
 <li class="nav-item"><a class="nav-link  text-dark" href="<?=$mobilkat['seo']?>"> <?=$mobilkat['adi']?> </a></li>
                  <?php }?>     


                        <li class="nav-item"><a class="nav-link  text-dark" href="iletisim"> İletişim </a></li>
                    </ul>

                </nav>
            </div>
            <div class="modal-footer">
                <p><?=$ayar['footer_copyright']?></p>
            </div>
        </div>
    </div> 
</div>

    </header>