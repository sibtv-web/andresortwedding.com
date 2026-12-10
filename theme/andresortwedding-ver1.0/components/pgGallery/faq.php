<section id="faq" class=" pgGallery_faq bg-wht-1">
  <div class="pgGallery_faq__inner">
    <div class="fade-anime" data-fade="fade-up">
      <div class="pgGallery_head_ttl">
        <img src="<?php echo esc_url(get_theme_file_uri('assets/images/gallery/heading_icon_couple.svg')); ?>" alt="アイコン">
        <h2 class="pgGallery_head_txt">
          リゾートフォトの<br><span>よくある質問</span>
        </h2>
      </div>
    </div>
    <ul class="pgGallery_faq__block fade-anime" data-fade="fade-up-cont">
      <?php
      $data = arw_get_faq_data('gallery');
      $counter = 1;
      foreach ($data as $item):
      ?>
        <li class="pgGallery_faq__block-itm">
          <div class="q bg-beg-2" data-faq="faq-<?php echo $counter; ?>">
            <h3 class="flex"><span class="ft-blu-1">Q</span><?php echo $item["q"]; ?></h3>
          </div>
          <div id="faq-<?php echo $counter; ?>" class="a">
            <div class="flex-bt">
              <p class="a__txt ft-blu-1">A</p>
              <div class="a__content">
                <p class="a__main"><?php echo $item["a"]; ?></p>
                <?php
                if (isset($item['list-ttl']) && is_array($item['list-ttl']) && !empty($item['list-ttl'])):
                  $cnt = 0;
                ?>
                  <ul class="a__tb flex-bt">
                    <?php foreach ($item["list-ttl"] as $d): ?>
                      <li class="a__dt bg-beg-2">
                        <div class="inner">
                          <p class="inner__ttl"><?php echo $d; ?></p>
                          <div class="inner__dsc">
                            <?php echo $item["list-desc"][$cnt]; ?>
                          </div>
                        </div>
                      </li>
                    <?php
                      $cnt++;
                    endforeach;
                    ?>
                  </ul>
                <?php endif; ?>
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