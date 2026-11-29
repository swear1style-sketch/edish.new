<?php
/**
 * Plugin Name: Edish Forms
 * Description: Receives the site's feedback and contact forms into private dashboard menus.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 */

defined( 'ABSPATH' ) || exit;

const EDISH_CAP   = 'edish_manage_submissions';
const EDISH_TYPES = array(
	'feedback' => 'edish_feedback',
	'enquiry'  => 'edish_enquiry',
);
const EDISH_FIELDS = array(
	'edish_feedback' => array( 'email' => 'Email', 'rating' => 'Rating' ),
	'edish_enquiry'  => array(
		'email'      => 'Email',
		'capability' => 'Capability',
		'model'      => 'Setting up',
		'size'       => 'Team size',
		'location'   => 'Location',
	),
);
const EDISH_LIMIT = 5; // Submissions per visitor per hour.

/* ---------- Access and storage ---------- */

// Administrators always have access. Anyone else needs the checkbox on their user profile.
add_filter( 'user_has_cap', function ( $caps ) {
	if ( ! empty( $caps['manage_options'] ) ) {
		$caps[ EDISH_CAP ] = true;
	}
	return $caps;
} );

add_action( 'init', function () {
	$labels = array(
		'edish_feedback' => array( 'Feedback', 'dashicons-star-half' ),
		'edish_enquiry'  => array( 'Enquiries', 'dashicons-email-alt' ),
	);
	$caps = array_fill_keys( array(
		'edit_posts', 'edit_others_posts', 'edit_private_posts', 'edit_published_posts', 'publish_posts',
		'read_private_posts', 'delete_posts', 'delete_others_posts', 'delete_private_posts', 'delete_published_posts',
	), EDISH_CAP );
	$caps['create_posts'] = 'do_not_allow';
	foreach ( $labels as $type => list( $label, $icon ) ) {
		register_post_type( $type, array(
			'labels'          => array(
				'name'               => $label,
				'singular_name'      => $label,
				'edit_item'          => "View $label",
				'search_items'       => "Search $label",
				'not_found'          => 'Nothing received yet.',
				'not_found_in_trash' => 'Trash is empty.',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => $icon,
			'menu_position'   => 26,
			'supports'        => array( '' ),
			'capability_type' => array( 'edish_submission', 'edish_submissions' ),
			'capabilities'    => $caps,
			'map_meta_cap'    => true,
			'rewrite'         => false,
			'query_var'       => false,
		) );
	}
} );

/* ---------- Receiving a form ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'edish/v1', '/submit', array(
		'methods'             => 'POST',
		'permission_callback' => '__return_true', // Public form; no nonce because pages are cached.
		'callback'            => 'edish_receive',
	) );
} );

function edish_receive( WP_REST_Request $request ) {
	$in = $request->get_json_params();
	if ( ! is_array( $in ) || strlen( $request->get_body() ) > 50000 ) {
		return new WP_Error( 'edish_invalid', 'Invalid form.', array( 'status' => 400 ) );
	}
	$origin = $request->get_header( 'origin' );
	if ( $origin && wp_parse_url( $origin, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST ) ) {
		return new WP_Error( 'edish_origin', 'Not allowed.', array( 'status' => 403 ) );
	}
	$get = fn( $key ) => isset( $in[ $key ] ) && is_string( $in[ $key ] ) ? trim( $in[ $key ] ) : '';

	$type = EDISH_TYPES[ $get( 'type' ) ] ?? '';
	$name = mb_substr( sanitize_text_field( $get( 'name' ) ), 0, 100 );
	$mail = sanitize_email( $get( 'email' ) );
	$text = mb_substr( sanitize_textarea_field( $get( 'message' ) ), 0, 5000 );
	$ok   = $type && '' !== $name && is_email( $mail ) && strlen( $mail ) <= 254 && $mail === $get( 'email' );
	if ( 'edish_feedback' === $type ) {
		$ok = $ok && '' !== $text && preg_match( '/\A[1-5]\z/', $get( 'rating' ) );
	}
	if ( ! $ok ) {
		return new WP_Error( 'edish_invalid', 'Please check the form.', array( 'status' => 400 ) );
	}
	if ( '' !== $get( 'edish_hp' ) ) {
		return new WP_Error( 'edish_spam', 'Not saved.', array( 'status' => 403 ) );
	}

	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? wp_unslash( $_SERVER['REMOTE_ADDR'] ) : '';
	$key   = 'edish_rate_' . substr( wp_hash( $ip . gmdate( 'YmdH' ) ), 0, 24 );
	$count = (int) get_transient( $key );
	if ( $count >= EDISH_LIMIT ) {
		return new WP_Error( 'edish_rate', 'Too many messages.', array( 'status' => 429 ) );
	}
	set_transient( $key, $count + 1, HOUR_IN_SECONDS );

	$meta = array( '_edish_status' => 'new' );
	foreach ( array_keys( EDISH_FIELDS[ $type ] ) as $field ) {
		$meta[ "_edish_$field" ] = 'email' === $field ? $mail : mb_substr( sanitize_text_field( $get( $field ) ), 0, 120 );
	}
	$id = wp_insert_post( wp_slash( array(
		'post_type'    => $type,
		'post_status'  => 'private',
		'post_title'   => "$name ($mail)",
		'post_content' => $text,
		'meta_input'   => $meta,
	) ), true );
	if ( is_wp_error( $id ) ) {
		return new WP_Error( 'edish_save', 'Could not save.', array( 'status' => 500 ) );
	}

	$to = get_option( 'edish_notify', '' );
	if ( $to ) {
		// A mail failure must not lose or duplicate a saved message.
		wp_mail( $to, 'New Edish ' . $get( 'type' ), "A new message has arrived.\n\n" . admin_url( "post.php?post=$id&action=edit" ) );
	}
	return new WP_REST_Response( array( 'saved' => true ), 201 );
}

/* ---------- Dashboard lists ---------- */

foreach ( EDISH_TYPES as $edish_type ) {
	add_filter( "manage_{$edish_type}_posts_columns", function ( $cols ) use ( $edish_type ) {
		$new = array( 'cb' => $cols['cb'], 'title' => 'From', 'edish_message' => 'Message' );
		if ( 'edish_feedback' === $edish_type ) {
			$new['edish_rating'] = 'Rating';
		} else {
			$new['edish_capability'] = 'Capability';
		}
		return $new + array( 'edish_status' => 'Status', 'date' => 'Received' );
	} );
	add_action( "manage_{$edish_type}_posts_custom_column", function ( $col, $id ) {
		if ( 'edish_message' === $col ) {
			echo esc_html( wp_trim_words( get_post( $id )->post_content, 18 ) );
		} else {
			$value = get_post_meta( $id, '_' . $col, true );
			echo esc_html( 'edish_status' === $col ? ucfirst( $value ) : $value );
		}
	}, 10, 2 );
	add_filter( "bulk_actions-edit-$edish_type", function ( $actions ) {
		unset( $actions['edit'] );
		return array( 'edish_reviewed' => 'Mark reviewed', 'edish_new' => 'Mark new' ) + $actions;
	} );
	add_filter( "handle_bulk_actions-edit-$edish_type", function ( $url, $action, $ids ) {
		if ( in_array( $action, array( 'edish_reviewed', 'edish_new' ), true ) ) {
			foreach ( $ids as $id ) {
				if ( in_array( get_post_type( $id ), EDISH_TYPES, true ) && current_user_can( 'edit_post', $id ) ) {
					update_post_meta( $id, '_edish_status', substr( $action, 6 ) );
				}
			}
		}
		return $url;
	}, 10, 3 );
	add_action( "add_meta_boxes_$edish_type", function ( $post ) use ( $edish_type ) {
		remove_meta_box( 'submitdiv', $edish_type, 'side' );
		remove_meta_box( 'slugdiv', $edish_type, 'normal' );
		add_meta_box( 'edish_details', 'Message', 'edish_details', $edish_type, 'normal', 'high' );
	} );
}
unset( $edish_type );

add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( in_array( $post->post_type, EDISH_TYPES, true ) ) {
		unset( $actions['inline hide-if-no-js'], $actions['view'] );
	}
	return $actions;
}, 10, 2 );

add_action( 'manage_posts_extra_tablenav', function ( $which ) {
	$type = get_current_screen()->post_type;
	if ( 'top' === $which && in_array( $type, EDISH_TYPES, true ) && current_user_can( EDISH_CAP ) ) {
		$url = wp_nonce_url( admin_url( "admin-post.php?action=edish_csv&type=$type" ), 'edish_csv' );
		printf( '<div class="alignleft actions"><a class="button" href="%s">Export CSV</a></div>', esc_url( $url ) );
	}
} );

function edish_details( $post ) {
	wp_nonce_field( 'edish_status', 'edish_nonce' );
	echo '<table class="form-table"><tr><th>From</th><td>' . esc_html( $post->post_title ) . '</td></tr>';
	foreach ( EDISH_FIELDS[ $post->post_type ] as $field => $label ) {
		echo '<tr><th>' . esc_html( $label ) . '</th><td>' . esc_html( get_post_meta( $post->ID, "_edish_$field", true ) ) . '</td></tr>';
	}
	echo '<tr><th>Message</th><td style="white-space:pre-wrap">' . esc_html( $post->post_content ) . '</td></tr><tr><th>Status</th><td><select name="edish_status">';
	foreach ( array( 'new' => 'New', 'reviewed' => 'Reviewed' ) as $value => $label ) {
		printf( '<option value="%s"%s>%s</option>', esc_attr( $value ), selected( get_post_meta( $post->ID, '_edish_status', true ), $value, false ), esc_html( $label ) );
	}
	echo '</select></td></tr></table>';
	submit_button( 'Save', 'primary', 'save', false );
}

add_action( 'save_post', function ( $id, $post ) {
	$nonce  = isset( $_POST['edish_nonce'] ) ? sanitize_key( $_POST['edish_nonce'] ) : '';
	$status = isset( $_POST['edish_status'] ) ? sanitize_key( $_POST['edish_status'] ) : '';
	if ( in_array( $post->post_type, EDISH_TYPES, true ) && wp_verify_nonce( $nonce, 'edish_status' )
		&& current_user_can( 'edit_post', $id ) && in_array( $status, array( 'new', 'reviewed' ), true ) ) {
		update_post_meta( $id, '_edish_status', $status );
	}
}, 10, 2 );

/* ---------- CSV export ---------- */

add_action( 'admin_post_edish_csv', function () {
	check_admin_referer( 'edish_csv' );
	$type = isset( $_GET['type'] ) ? sanitize_key( $_GET['type'] ) : '';
	if ( ! current_user_can( EDISH_CAP ) || ! in_array( $type, EDISH_TYPES, true ) ) {
		wp_die( 'Not allowed.', 403 );
	}
	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( "Content-Disposition: attachment; filename=$type.csv" );
	// Stop spreadsheets running visitor text as a formula.
	$safe = fn( $v ) => preg_match( '/^[\s]*[=+\-@]|^[\t\r]/', $v ) ? "'" . $v : $v;
	$out  = fopen( 'php://output', 'w' );
	fputs( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, array_merge( array( 'Received', 'From' ), array_values( EDISH_FIELDS[ $type ] ), array( 'Message', 'Status' ) ), ',', '"', '' );
	foreach ( get_posts( array( 'post_type' => $type, 'post_status' => 'private', 'numberposts' => -1 ) ) as $post ) {
		$row = array( $post->post_date, $post->post_title );
		foreach ( array_keys( EDISH_FIELDS[ $type ] ) as $field ) {
			$row[] = (string) get_post_meta( $post->ID, "_edish_$field", true );
		}
		$row[] = $post->post_content;
		$row[] = (string) get_post_meta( $post->ID, '_edish_status', true );
		fputcsv( $out, array_map( $safe, $row ), ',', '"', '' );
	}
	exit;
} );

/* ---------- Settings: alert address (Settings > General) and per-user access ---------- */

add_action( 'admin_init', function () {
	register_setting( 'general', 'edish_notify', array( 'type' => 'string', 'sanitize_callback' => 'sanitize_email', 'default' => '' ) );
	add_settings_field( 'edish_notify', 'Edish form alerts', function () {
		printf( '<input name="edish_notify" type="email" class="regular-text" value="%s"><p class="description">Leave empty for no email alerts.</p>', esc_attr( get_option( 'edish_notify', '' ) ) );
	}, 'general' );
} );

add_action( 'edit_user_profile', function ( $user ) {
	if ( current_user_can( 'manage_options' ) ) {
		wp_nonce_field( 'edish_access', 'edish_access_nonce' );
		printf( '<h2>Edish Forms</h2><label><input type="checkbox" name="edish_access" value="1"%s> Can view feedback and enquiries</label>', checked( $user->has_cap( EDISH_CAP ), true, false ) );
	}
} );

add_action( 'edit_user_profile_update', function ( $user_id ) {
	$nonce = isset( $_POST['edish_access_nonce'] ) ? sanitize_key( $_POST['edish_access_nonce'] ) : '';
	if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'edit_user', $user_id ) || ! wp_verify_nonce( $nonce, 'edish_access' ) ) {
		return;
	}
	$user = new WP_User( $user_id );
	empty( $_POST['edish_access'] ) ? $user->remove_cap( EDISH_CAP ) : $user->add_cap( EDISH_CAP );
} );

/* ---------- Tools > Export / Erase Personal Data ---------- */

function edish_by_email( $email ) {
	return get_posts( array(
		'post_type'   => array_values( EDISH_TYPES ),
		'post_status' => array( 'private', 'trash' ),
		'numberposts' => -1,
		'meta_key'    => '_edish_email',
		'meta_value'  => $email,
	) );
}

add_filter( 'wp_privacy_personal_data_exporters', function ( $list ) {
	$list['edish'] = array( 'exporter_friendly_name' => 'Edish Forms', 'callback' => function ( $email ) {
		$data = array();
		foreach ( edish_by_email( $email ) as $post ) {
			$rows = array( array( 'name' => 'From', 'value' => $post->post_title ), array( 'name' => 'Message', 'value' => $post->post_content ) );
			foreach ( EDISH_FIELDS[ $post->post_type ] as $field => $label ) {
				$rows[] = array( 'name' => $label, 'value' => get_post_meta( $post->ID, "_edish_$field", true ) );
			}
			$data[] = array( 'group_id' => 'edish', 'group_label' => 'Form messages', 'item_id' => "edish-$post->ID", 'data' => $rows );
		}
		return array( 'data' => $data, 'done' => true );
	} );
	return $list;
} );

add_filter( 'wp_privacy_personal_data_erasers', function ( $list ) {
	$list['edish'] = array( 'eraser_friendly_name' => 'Edish Forms', 'callback' => function ( $email ) {
		$removed = 0;
		foreach ( edish_by_email( $email ) as $post ) {
			$removed += wp_delete_post( $post->ID, true ) ? 1 : 0;
		}
		return array( 'items_removed' => $removed, 'items_retained' => false, 'messages' => array(), 'done' => true );
	} );
	return $list;
} );
