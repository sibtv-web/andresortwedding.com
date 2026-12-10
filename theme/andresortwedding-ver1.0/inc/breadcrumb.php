<?php
/**
 * パンくずリスト データ生成
 *
 * 表示用コンポーネント（components/parts/breadcrumb.php）と
 * Yoast SEO の構造化データ（inc/schema.php）の両方からこの関数を参照し、
 * 画面表示と BreadcrumbList の内容を常に一致させる。
 *
 * @return array<int, array{name: string, url: string}> 先頭が TOP、末尾が現在ページ
 */
function arw_get_breadcrumb_items() {
  if ( is_front_page() || is_home() ) {
    return [];
  }

  $items = [
    [
      'name' => 'TOP',
      'url'  => home_url( '/' ),
    ],
  ];

  if ( is_singular() ) {
    $post      = get_queried_object();
    $post_type = get_post_type( $post );

    // カスタム投稿（お役立ち記事など）はアーカイブページを中間階層に入れる
    if ( 'page' !== $post_type && 'post' !== $post_type ) {
      $archive = arw_get_post_type_archive_item( $post_type );
      if ( $archive ) {
        $items[] = $archive;
      }
    }

    // 固定ページの親階層
    if ( is_post_type_hierarchical( $post_type ) ) {
      foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor_id ) {
        $items[] = [
          'name' => arw_get_breadcrumb_post_title( $ancestor_id ),
          'url'  => get_permalink( $ancestor_id ),
        ];
      }
    }

    $items[] = [
      'name' => arw_get_breadcrumb_post_title( $post->ID ),
      'url'  => get_permalink( $post ),
    ];
  } elseif ( is_post_type_archive() ) {
    $post_type = get_query_var( 'post_type' );
    $post_type = is_array( $post_type ) ? reset( $post_type ) : $post_type;
    $archive   = arw_get_post_type_archive_item( $post_type );
    if ( $archive ) {
      $items[] = $archive;
    }
  } elseif ( is_tax() || is_category() || is_tag() ) {
    $term     = get_queried_object();
    $taxonomy = get_taxonomy( $term->taxonomy );
    // タクソノミーが紐づく投稿タイプのアーカイブを中間階層に入れる
    if ( $taxonomy && ! empty( $taxonomy->object_type ) ) {
      $archive = arw_get_post_type_archive_item( $taxonomy->object_type[0] );
      if ( $archive ) {
        $items[] = $archive;
      }
    }
    $items[] = [
      'name' => single_term_title( '', false ),
      'url'  => get_term_link( $term ),
    ];
  } elseif ( is_search() ) {
    $items[] = [
      'name' => sprintf( '「%s」の検索結果', get_search_query() ),
      'url'  => get_search_link(),
    ];
  } elseif ( is_404() ) {
    $items[] = [
      'name' => 'ページが見つかりません',
      'url'  => '',
    ];
  }

  return apply_filters( 'arw_breadcrumb_items', $items );
}

/**
 * パンくず用の投稿タイトル
 * Yoast SEO の「パンくずリストのタイトル」が設定されていればそれを優先する。
 */
function arw_get_breadcrumb_post_title( $post_id ) {
  $bc_title = get_post_meta( $post_id, '_yoast_wpseo_bctitle', true );
  $title    = $bc_title ? $bc_title : get_the_title( $post_id );
  return wp_strip_all_tags( $title );
}

/**
 * 投稿タイプアーカイブの階層アイテム
 */
function arw_get_post_type_archive_item( $post_type ) {
  $object = get_post_type_object( $post_type );
  $url    = get_post_type_archive_link( $post_type );
  if ( ! $object || ! $url ) {
    return null;
  }
  return [
    'name' => wp_strip_all_tags( $object->labels->name ),
    'url'  => $url,
  ];
}
