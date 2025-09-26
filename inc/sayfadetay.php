 <section>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
             
<ul class="breadcrumbs bg-light mb-4">
    <li class="breadcrumbs__item">
        <a href="index.html" class="breadcrumbs__url">
            <i class="fa fa-home"></i> Anasayfa</a>
    </li>
    <li class="breadcrumbs__item">
        <a href="#" class="breadcrumbs__url">Kurumsal</a>
    </li>
    <li class="breadcrumbs__item breadcrumbs__item--current">
       <?=$sayfalar['adi']?>
    </li>
</ul>
                  

                    
<div class="wrap__about-us">
                        <h2><?=$sayfalar['adi']?></h2>
                       
                        <p>

                           <?=$sayfalar['aciklama']?>
                        </p>

                        <figure class="float-left mr-3">
                            <img src="admin/resimler/<?=$sayfalar['resim']?>" alt="<?=$sayfalar['adi']?>" class="img-fluid">
                        </figure>
                      
                        <div class="clearfix"></div>
                       

                    </div>
                </div>


            </div>
        </div>
    </section>