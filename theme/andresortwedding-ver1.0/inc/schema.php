<?php
/**
 * Yoast SEO 構造化データ（JSON-LD）の拡張
 *
 * Yoast が出力する @graph に対して、Google 検索・AI による概要（AI Overviews）等で
 * 引用・理解されやすいよう、以下を追加／補正する。
 *
 *  - BreadcrumbList : 画面のパンくず（inc/breadcrumb.php）と同一内容に差し替え
 *  - WebSite        : 説明文・別名を補完
 *  - Organization   : サイト名・別名・説明・運営会社（親組織）を補完
 *  - WebPage        : about（主題）、area ページは対象地域（Place）、記事は更新日を補完
 *  - Article        : お役立ち記事（wedding-magazine）詳細に記事情報を追加
 *  - FAQPage        : 画面に表示している FAQ（inc/data/faq.php）を Question/Answer として追加
 *  - ItemList       : お役立ち記事一覧に最新記事のリストを追加
 *
 * Yoast SEO が無効な場合はフィルターが呼ばれないだけで、サイト表示には影響しない。
 */

/* ------------------------------------------------------------
  共通値
------------------------------------------------------------ */
function arw_schema_site_name() {
  return '＆ Resort Wedding';
}

function arw_schema_site_description() {
  return 'リゾートウェディング情報をお届けする、＆ Resort Wedding（アンドリゾートウェディング）。ハワイ・グアム・沖縄など人気エリアの紹介や魅力、費用・事前準備・当日の流れまで、リゾート挙式の基本情報と最新情報を発信しています。';
}

/** 記事の運営主体（編集部） */
function arw_schema_editorial() {
  return [
    '@type' => 'Organization',
    '@id'   => home_url( '/#editorial' ),
    'name'  => arw_schema_site_name() . ' 編集部',
    'url'   => home_url( '/' ),
    'parentOrganization' => [ '@id' => home_url( '/#organization' ) ],
  ];
}

/** 固定ページのスラッグ → 主題となる地域 */
function arw_schema_area_places() {
  return [
    'hawaii'  => [
      '@type'   => 'Place',
      'name'    => 'ハワイ',
      'sameAs'  => 'https://ja.wikipedia.org/wiki/ハワイ州',
    ],
    'guam'    => [
      '@type'   => 'Place',
      'name'    => 'グアム',
      'sameAs'  => 'https://ja.wikipedia.org/wiki/グアム',
    ],
    'okinawa' => [
      '@type'   => 'Place',
      'name'    => '沖縄',
      'sameAs'  => 'https://ja.wikipedia.org/wiki/沖縄県',
    ],
  ];
}

/** 現在のページで構造化データに出す FAQ のキー（なければ null） */
function arw_schema_faq_key() {
  if ( is_front_page() ) {
    return 'top';
  }
  if ( is_page( 'gallery' ) ) {
    return 'gallery';
  }
  return null;
}

/** HTML を含む文字列をプレーンテキストに整形 */
function arw_schema_plain_text( $html ) {
  $text = preg_replace( '#<br\s*/?>#i', "\n", (string) $html );
  $text = preg_replace( '#</span>\s*<span[^>]*>#i', '', $text );
  $text = preg_replace( '#</p>\s*<p[^>]*>#i', ' / ', $text );
  $text = wp_strip_all_tags( $text );
  $text = html_entity_decode( $text, ENT_QUOTES, 'UTF-8' );
  $text = preg_replace( "/[ \t]+/u", ' ', $text );
  $text = preg_replace( "/\n\s*/u", "\n", $text );
  return trim( $text );
}

/** FAQ 1件分の回答テキスト（画面の表示内容をそのまま連結） */
function arw_schema_faq_answer_text( $item ) {
  $parts = [];
  foreach ( [ 'a', 'desc' ] as $key ) {
    if ( ! empty( $item[ $key ] ) ) {
      $parts[] = arw_schema_plain_text( $item[ $key ] );
    }
  }
  if ( ! empty( $item['list-ttl'] ) && is_array( $item['list-ttl'] ) ) {
    foreach ( $item['list-ttl'] as $i => $ttl ) {
      $desc    = isset( $item['list-desc'][ $i ] ) ? arw_schema_plain_text( $item['list-desc'][ $i ] ) : '';
      $parts[] = '【' . arw_schema_plain_text( $ttl ) . '】' . str_replace( "\n", '', $desc );
    }
  }
  return implode( "\n", array_filter( $parts ) );
}

/** graph 内の WebPage ノードの @id を取得 */
function arw_schema_find_webpage_id( $graph, $context = null ) {
  if ( $context && ! empty( $context->main_schema_id ) ) {
    return $context->main_schema_id;
  }
  foreach ( $graph as $node ) {
    $types = isset( $node['@type'] ) ? (array) $node['@type'] : [];
    if ( array_intersect( $types, [ 'WebPage', 'CollectionPage', 'ItemPage', 'FAQPage' ] ) ) {
      return $node['@id'];
    }
  }
  return null;
}

/* ------------------------------------------------------------
  BreadcrumbList：画面のパンくずと同一内容にする
------------------------------------------------------------ */
add_filter( 'wpseo_schema_breadcrumb', function ( $data ) {
  if ( ! function_exists( 'arw_get_breadcrumb_items' ) ) {
    return $data;
  }
  $items = arw_get_breadcrumb_items();
  if ( count( $items ) < 2 ) {
    return $data;
  }

  $elements = [];
  foreach ( array_values( $items ) as $i => $item ) {
    $element = [
      '@type'    => 'ListItem',
      'position' => $i + 1,
      'name'     => $item['name'],
    ];
    if ( ! empty( $item['url'] ) ) {
      $element['item'] = $item['url'];
    }
    $elements[] = $element;
  }
  $data['itemListElement'] = $elements;
  return $data;
} );

/* ------------------------------------------------------------
  WebSite
------------------------------------------------------------ */
add_filter( 'wpseo_schema_website', function ( $data ) {
  if ( empty( $data['description'] ) ) {
    $data['description'] = arw_schema_site_description();
  }
  $data['alternateName'] = [ 'アンドリゾートウェディング', '&Resort Wedding' ];
  return $data;
} );

/* ------------------------------------------------------------
  Organization
------------------------------------------------------------ */
add_filter( 'wpseo_schema_organization', function ( $data ) {
  $data['name']          = arw_schema_site_name();
  $data['alternateName'] = [ 'アンドリゾートウェディング', '&Resort Wedding', 'リゾートウェディング情報サイト｜＆ Resort Wedding' ];
  $data['description']   = arw_schema_site_description();
  $data['parentOrganization'] = [
    '@type'         => 'Organization',
    'name'          => '株式会社シブヤテレビジョン',
    'alternateName' => 'Shibuya Television',
    'url'           => 'https://www.sib.tv/',
    'foundingDate'  => '1998-08-17',
  ];
  $data['knowsAbout'] = [ 'リゾートウェディング', '海外挙式', 'ハワイウェディング', 'グアムウェディング', '沖縄ウェディング', 'フォトウェディング' ];
  return $data;
} );

/* ------------------------------------------------------------
  WebPage
------------------------------------------------------------ */
add_filter( 'wpseo_schema_webpage', function ( $data ) {
  $data['publisher'] = [ '@id' => home_url( '/#organization' ) ];

  // ページの主題
  $about  = [ '@type' => 'Thing', 'name' => 'リゾートウェディング' ];
  $places = arw_schema_area_places();
  if ( is_page() ) {
    $slug = get_post_field( 'post_name', get_queried_object_id() );
    if ( isset( $places[ $slug ] ) ) {
      $data['about']           = [ $about, $places[ $slug ] ];
      $data['contentLocation'] = $places[ $slug ];
    } elseif ( 'area' === $slug ) {
      $data['about']    = $about;
      $data['mentions'] = array_values( $places );
    } elseif ( ! in_array( $slug, [ 'company', 'disclaimer', 'link' ], true ) ) {
      $data['about'] = $about;
    }
  } elseif ( is_singular( 'wedding-magazine' ) || is_post_type_archive( 'wedding-magazine' ) ) {
    $data['about'] = $about;
  }

  // お役立ち記事：更新日を補完
  if ( is_singular( 'wedding-magazine' ) ) {
    if ( empty( $data['dateModified'] ) ) {
      $data['dateModified'] = get_the_modified_date( 'c', get_queried_object_id() );
    }
  }

  // FAQ を表示しているページは FAQPage を併記
  $faq_key = arw_schema_faq_key();
  if ( $faq_key && function_exists( 'arw_get_faq_data' ) ) {
    $faqs = arw_get_faq_data( $faq_key );
    if ( $faqs ) {
      $types         = (array) $data['@type'];
      $types[]       = 'FAQPage';
      $data['@type'] = array_values( array_unique( $types ) );
      $main_entity   = [];
      foreach ( array_keys( $faqs ) as $i ) {
        $main_entity[] = [ '@id' => $data['@id'] . '#faq-' . ( $i + 1 ) ];
      }
      $data['mainEntity'] = $main_entity;
    }
  }

  // お役立ち記事一覧：最新記事リスト
  if ( is_post_type_archive( 'wedding-magazine' ) ) {
    $posts = get_posts( [
      'post_type'      => 'wedding-magazine',
      'post_status'    => 'publish',
      'posts_per_page' => 20,
      'orderby'        => 'date',
      'order'          => 'DESC',
      'no_found_rows'  => true,
    ] );
    if ( $posts ) {
      $list = [];
      foreach ( $posts as $i => $p ) {
        $list[] = [
          '@type'    => 'ListItem',
          'position' => $i + 1,
          'url'      => get_permalink( $p ),
          'name'     => wp_strip_all_tags( get_the_title( $p ) ),
        ];
      }
      $data['mainEntity'] = [
        '@type'           => 'ItemList',
        'itemListOrder'   => 'https://schema.org/ItemListOrderDescending',
        'numberOfItems'   => count( $list ),
        'itemListElement' => $list,
      ];
    }
  }

  return $data;
} );

/* ------------------------------------------------------------
  Graph へのノード追加（Article / Question）
------------------------------------------------------------ */
add_filter( 'wpseo_schema_graph', function ( $graph, $context = null ) {
  if ( ! is_array( $graph ) ) {
    return $graph;
  }
  $webpage_id = arw_schema_find_webpage_id( $graph, $context );
  if ( ! $webpage_id ) {
    return $graph;
  }

  // ---- お役立ち記事詳細：Article
  if ( is_singular( 'wedding-magazine' ) ) {
    $has_article = false;
    $description = '';
    $has_image   = false;
    foreach ( $graph as $node ) {
      $types = isset( $node['@type'] ) ? (array) $node['@type'] : [];
      if ( array_intersect( $types, [ 'Article', 'BlogPosting', 'NewsArticle' ] ) ) {
        $has_article = true;
      }
      if ( isset( $node['@id'] ) && $node['@id'] === $webpage_id ) {
        $description = isset( $node['description'] ) ? $node['description'] : '';
        $has_image   = ! empty( $node['primaryImageOfPage'] );
      }
    }

    if ( ! $has_article ) {
      $post_id  = get_queried_object_id();
      $headline = wp_strip_all_tags( get_the_title( $post_id ) );
      // Google 推奨の headline 上限（110文字）を超える場合は省略（mb_* は WP のポリフィルあり）
      if ( mb_strlen( $headline ) > 110 ) {
        $headline = mb_substr( $headline, 0, 109 ) . '…';
      }
      $article  = [
        '@type'            => 'Article',
        '@id'              => $webpage_id . '#article',
        'isPartOf'         => [ '@id' => $webpage_id ],
        'mainEntityOfPage' => [ '@id' => $webpage_id ],
        'headline'         => $headline,
        'datePublished'    => get_the_date( 'c', $post_id ),
        'dateModified'     => get_the_modified_date( 'c', $post_id ),
        'author'           => arw_schema_editorial(),
        'publisher'        => [ '@id' => home_url( '/#organization' ) ],
        'about'            => [ '@type' => 'Thing', 'name' => 'リゾートウェディング' ],
        'inLanguage'       => 'ja',
      ];
      if ( $description ) {
        $article['description'] = $description;
      }
      if ( $has_image ) {
        $article['image']        = [ '@id' => $webpage_id . '#primaryimage' ];
        $article['thumbnailUrl'] = get_the_post_thumbnail_url( $post_id, 'full' );
      }
      $cats = get_the_terms( $post_id, 'magazine_category' );
      if ( $cats && ! is_wp_error( $cats ) ) {
        $article['articleSection'] = wp_list_pluck( $cats, 'name' );
      }
      $tags = get_the_terms( $post_id, 'magazine_tag' );
      if ( $tags && ! is_wp_error( $tags ) ) {
        $article['keywords'] = wp_list_pluck( $tags, 'name' );
      }
      $graph[] = array_filter( $article );
    }
  }

  // ---- FAQ：Question / Answer
  $faq_key = arw_schema_faq_key();
  if ( $faq_key && function_exists( 'arw_get_faq_data' ) ) {
    foreach ( arw_get_faq_data( $faq_key ) as $i => $item ) {
      $graph[] = [
        '@type'          => 'Question',
        '@id'            => $webpage_id . '#faq-' . ( $i + 1 ),
        'position'       => $i + 1,
        'name'           => arw_schema_plain_text( $item['q'] ),
        'answerCount'    => 1,
        'acceptedAnswer' => [
          '@type' => 'Answer',
          'text'  => arw_schema_faq_answer_text( $item ),
        ],
        'inLanguage'     => 'ja',
      ];
    }
  }

  return $graph;
}, 10, 2 );
