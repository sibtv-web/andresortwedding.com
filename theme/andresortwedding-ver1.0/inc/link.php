<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">
<?php /* canonical は Yoast SEO が出力するため、Yoast 無効時のみテーマで出力（二重出力・一覧ページでの誤ったURL出力を防止） */ ?>
<?php if ( ! defined( 'WPSEO_VERSION' ) ) : ?>
<link rel="canonical" href="<?php echo esc_url( (is_front_page() || is_home()) ? home_url() : get_permalink() ); ?>">
<?php endif; ?>
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url(get_theme_file_uri('assets/images/apple-touch-icon.png')); ?>">
<link rel="icon" type="image/png" sizes="192x192" href="<?php echo esc_url(get_theme_file_uri('assets/images/android-touch-icon.png')); ?>">
<link rel="icon" href="<?php echo esc_url(get_theme_file_uri('assets/images/favicon.ico')); ?>">
<link rel="dns-prefetch" href="//twitter.com">
<link rel="dns-prefetch" href="//www.facebook.com">
