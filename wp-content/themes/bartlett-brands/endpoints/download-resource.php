<?php
$action_param = 'download-resource';

add_action( 'wp_ajax_' . $action_param, 'bartlett_download_resource' );
add_action( 'wp_ajax_nopriv_' . $action_param, 'bartlett_download_resource' );

function bartlett_download_resource() {

    $nonce = 'download-form-nonce';

    if (!wp_verify_nonce($_REQUEST[$nonce], $nonce)) {
        return wp_send_json(array('status' => 'Busted!'));
    }

    $resources_id = $_REQUEST['resourceId'];
    list($page_id, $repeater_key) = explode('-', $resources_id);

    $attachment_id = get_field('resources.boxes', $page_id)[$repeater_key]['box_form']['file'] ?: '';

    if(wp_get_attachment_url($attachment_id)) {
        return wp_send_json(array('url' => wp_get_attachment_url($attachment_id), 'fileName' => basename(get_attached_file($attachment_id))));
    }

}
