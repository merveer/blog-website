 <section class="wrapper__section p-0">
        <div class="wrapper__section__components">
            <footer>
    <div class="wrapper__footer bg__footer-dark pb-0">
        <div class="container">
            <div class="row">
            <?php
            $footerkategoricek=$db->query("select * from urun_kategori where durum='on' order by sira asc")->fetchAll(PDO::FETCH_ASSOC);
			foreach($footerkategoricek as $footerkategori){
			?>
                <div class="col-md-3">
                    <div class="widget__footer">
                        <div class="dropdown-footer ">
                            <h4 class="footer-title">
                                <?=$footerkategori['adi']?>
                                <span class="fa fa-angle-down"></span>
                            </h4>

                        </div>

                        <ul class="list-unstyled option-content is-hidden">
                           <?php
                           $fid = $footerkategori['id'];
						   $fcek=$db->query("select * from urunler where durum='on' and kategori='$fid'")->fetchAll(PDO::FETCH_ASSOC);
						   foreach($fcek as $fgoster){
						   ?>
                            <li>
                                <a href="<?=$fgoster['seo']?>"><?=$fgoster['adi']?></a>
                            </li>
                           
<?php }?>
                        </ul>
                    </div>
                </div>
              <?php }?>  
                
                
            </div>
        </div>
        <div class="mt-4">
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <figure class="image-logo">
                            <img src="admin/resimler/<?=$ayar['footer_logo']?>" alt="<?=$ayar['site_title']?>" class="logo-footer">
                        </figure>
                    </div>
                    <div class="col-md-8 my-auto ">

                        <div class="social__media">

                            <ul class="list-inline">

                                <li class="list-inline-item">
                                    <a href="<?=$sosyal['facebook']?>" target="_blank" class="btn btn-social rounded text-white facebook">
                                        <i class="fa fa-facebook"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a href="https://www.youtube.com/@mehmetakturk07" target="_blank" class="btn btn-social rounded text-white twitter">
                                        <i class="fa fa-youtube"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a  href="https://wa.me/905325664370?text=Merhaba,%20bilgi%20almak%20istiyorum" target="_blank" class="btn btn-social rounded text-white whatsapp">
                                        <i class="fa fa-whatsapp"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a  href="https://www.instagram.com/mehmetakturk07?igsh=cTYzdTA0MTYzNDAw" target="_blank" class="btn btn-social rounded text-white telegram">
                                        <i class="fa fa-instagram"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a  href="<?=$sosyal['twitter']?>" target="_blank" class="btn btn-social rounded text-white linkedin">
                                        <i class="fa fa-twitter"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

 
    <div class="wrapper__footer-bottom bg__footer-dark">
        <div class="container ">
            <div class="row">
                <div class="col-md-12">
                    <div class="border-top-1 bg__footer-bottom-section">
                        <ul class="list-inline link-column">
                            <?php
                            $footersayfacek=$db->query("select * from sayfalar where durum='on' order by sira asc")->fetchAll(PDO::FETCH_ASSOC);
							foreach($footersayfacek as $footersayfa){
							?>
                            <li class="list-inline-item">
                                <a href="<?=$footersayfa['seo']?>">
                                    <?=$footersayfa['adi']?>
                                </a>
                            </li>
                            <?php }?>
                        </ul>
                        <ul class="list-inline">
                            <li class="list-inline-item">
                                <span>
                                   <?=$ayar['footer_copyright']?>
                                </span>
                            </li>
                        </ul>

                    </div>

                </div>
            </div>
        </div>

    </div>
</footer>
          
        </div>
    </section>