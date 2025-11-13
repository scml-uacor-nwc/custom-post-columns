<?php
/*
   Plugin Name: NDD Custom Post Columns
   Plugin URI: https://scml.pt
   description: A plugin whose sole purpose in life is to make Pedro "Tiny Oz" Rosado happy
   Version: 1.0
   Author: Pedro Matias
   Author URI: https://pedromatias.dev
   License: GPL2
   */



add_filter('manage_obra_columns', 'ndd_filter_obra_columns');
function ndd_filter_obra_columns($columns)
{
  $columns['image'] = __('Image');
  $columns['local'] = __('Local', 'obra');
  $columns['data_da_obra'] = __('Data da obra', 'obra');
  return $columns;
}


add_filter('manage_obra_posts_columns', 'ndd_obra_columns');
function ndd_obra_columns($columns)
{

  $columns = array(
    'cb' => $columns['cb'],
    'image' => __('Image'),
    'title' => __('Title'),
    'local' => __('Local', 'obra'),
    'tipo' => __('Tipo', 'tipo'),
  );


  add_action('manage_obra_posts_custom_column', 'ndd_obra_column', 10, 2);
  function ndd_obra_column($column, $post_id)
  {
    // Image column
    if ('image' === $column) {
      echo get_the_post_thumbnail($post_id, array(80, 80));
    }

    // Local da obra column
    if ('local' === $column) {
      $local = get_post_meta($post_id, 'local_da_obra', true);

      if (!$local) {
        _e('n/a');
      } else {
        echo $local;
      }
    }
    // Tipo de obra column


    if ('tipo' === $column) {
      $tipo = get_post_meta($post_id, 'tipo_de_obra', true);
      do_action('qm/debug', 'This is the return of get_post_meta! - ' . $tipo[0]);
      if (!$tipo) {
        _e('n/a');
      } else {
        echo $tipo[0];
      }
    }
  }

  // sorting columns

  add_filter('manage_edit-obra_sortable_columns', 'ndd_obra_sortable_columns');
  function ndd_obra_sortable_columns($columns)
  {
    $columns['local'] = 'local_da_obra';
    return $columns;
  }


  add_action('pre_get_posts', 'ndd_posts_orderby');
  function ndd_posts_orderby($query)
  {
    if (!is_admin() || !$query->is_main_query()) {
      return;
    }

    if ('local_da_obra' === $query->get('orderby')) {
      $query->set('orderby', 'meta_value');
      $query->set('meta_key', 'local_da_obra');
      $query->set('meta_type', 'string');
    }
  }


  return $columns;
}
