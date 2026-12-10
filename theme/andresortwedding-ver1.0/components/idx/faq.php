<section id="faq" class="faq">
  <div class="faq__inner section__inner">
    <div class="faq__title section__title fade-anime" data-fade="fade-up">
      <!-- <p class="en ft-blu-1">Faq</p> -->
      <div class="en">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/images/font/ft_ttl_faq.svg')); ?>" alt="Faq">
      </div>
      <h2 class="jp"><span class="ft-sm">リゾートウェディングのリアル！</span><br/>みんなのQ&Aを総まとめ</h2>
    </div>
    <ul class="faq__block fade-anime" data-fade="fade-up-cont">
      <?php 
        $data = arw_get_faq_data('top');
        $counter = 1;
        foreach ($data as $item):
      ?>
        <li class="faq__block-itm">
          <div class="q bg-wht-1" data-faq="faq-<?php echo $counter;?>">
            <h3 class="flex"><span class="ft-blu-1">Q</span><?php echo $item["q"];?></h3>
          </div>
          <div id="faq-<?php echo $counter;?>" class="a">
            <div class="flex-bt">
              <p class="a__txt ft-blu-1">A</p>
              <div class="a__content">
                <p class="a__main"><?php echo $item["a"];?></p>
                <p class="a__desc"><?php echo $item["desc"];?></p>
                <?php if (is_array($item['img']) && !empty($item['img'])):?>
                  <ul class="a__img flex-bt">
                    <?php foreach ($item["img"] as $img): ?>
                      <li class="a__img-itm">
                        <img
                          src="<?php echo esc_url(get_theme_file_uri('assets/images/idx/faq/'.$img)); ?>"
                          alt="アンサー イメージ画像"
                        >
                      </li>
                    <?php endforeach;?>
                  </ul>
                <?php endif;?>
                <?php 
                  if (is_array($item['list-ttl']) && !empty($item['list-ttl'])):
                  $cnt = 0;
                ?>
                  <ul class="a__tb flex-bt">
                    <?php foreach ($item["list-ttl"] as $d): ?>
                      <li class="a__dt bg-wht-1">
                        <div class="inner">
                          <p class="inner__ttl"><?php echo $d;?></p>
                          <div class="inner__dsc">
                            <?php echo $item["list-desc"][$cnt];?>
                          </div>
                        </div>
                      </li>
                    <?php
                      $cnt++;
                      endforeach;
                    ?>
                  </ul>
                <?php endif;?>
              </div>
            </div>
          </div>
        </li>
      <?php
        $counter++;
        endforeach;
      ?>
    </ul>
  </div>
</section>