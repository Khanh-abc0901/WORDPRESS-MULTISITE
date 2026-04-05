<?php
/*
Plugin Name: Network Site Stats
Description: Hiển thị thống kê các site trong WordPress Multisite cho Super Admin.
Version: 1.0.0
Author: Nguyen Duy Khanh
Network: true
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! is_multisite() ) {
    return;
}

add_action('network_admin_menu', 'nss_register_network_menu');

function nss_register_network_menu() {
    add_menu_page(
        'Network Site Stats',
        'Network Site Stats',
        'manage_network',
        'network-site-stats',
        'nss_render_network_page',
        'dashicons-chart-bar',
        30
    );
}

function nss_render_network_page() {
    if ( ! current_user_can('manage_network') ) {
        return;
    }

    $sites = get_sites();

    echo '<div class="wrap">';
    echo '<h1>Network Site Stats</h1>';
    echo '<table class="widefat fixed striped">';
    echo '<thead>
            <tr>
                <th>Site ID</th>
                <th>Blog Name</th>
                <th>Site URL</th>
                <th>Post Count</th>
                <th>Latest Post Date</th>
            </tr>
          </thead>';
    echo '<tbody>';

    foreach ( $sites as $site ) {
        switch_to_blog( $site->blog_id );

        $blog_name = get_bloginfo('name');

        $count_posts = wp_count_posts('post');
        $published_count = isset($count_posts->publish) ? $count_posts->publish : 0;

        $latest_posts = get_posts(array(
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ));

        $latest_post_date = 'Chưa có bài viết';
        if ( ! empty($latest_posts) ) {
            $latest_post_date = get_the_date('d/m/Y H:i:s', $latest_posts[0]->ID);
        }

        $site_url = get_site_url();

        echo '<tr>';
        echo '<td>' . esc_html($site->blog_id) . '</td>';
        echo '<td>' . esc_html($blog_name) . '</td>';
        echo '<td><a href="' . esc_url($site_url) . '" target="_blank">' . esc_html($site_url) . '</a></td>';
        echo '<td>' . esc_html($published_count) . '</td>';
        echo '<td>' . esc_html($latest_post_date) . '</td>';
        echo '</tr>';

        restore_current_blog();
    }

    echo '</tbody>';
    echo '</table>';
    echo '</div>';
}