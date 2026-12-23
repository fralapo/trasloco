<?php
/**
 * Copyright (C) 2014-2018 ServMask Inc.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 *
 * ███████╗███████╗██████╗ ██╗   ██╗███╗   ███╗ █████╗ ███████╗██╗  ██╗
 * ██╔════╝██╔════╝██╔══██╗██║   ██║████╗ ████║██╔══██╗██╔════╝██║ ██╔╝
 * ███████╗█████╗  ██████╔╝██║   ██║██╔████╔██║███████║███████╗█████╔╝
 * ╚════██║██╔══╝  ██╔══██╗╚██╗ ██╔╝██║╚██╔╝██║██╔══██║╚════██║██╔═██╗
 * ███████║███████╗██║  ██║ ╚████╔╝ ██║ ╚═╝ ██║██║  ██║███████║██║  ██╗
 * ╚══════╝╚══════╝╚═╝  ╚═╝  ╚═══╝  ╚═╝     ╚═╝╚═╝  ╚═╝╚══════╝╚═╝  ╚═╝
 */

/**
 * Get storage absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_storage_path( $params ) {
	if ( empty( $params['storage'] ) ) {
		throw new Trasloco_Storage_Exception( __( 'Unable to locate storage path.', TRASLOCO_PLUGIN_NAME ) );
	}

	// Only a plain folder name: letters, digits, dash, underscore
	if ( ! preg_match( '/^[A-Za-z0-9_-]+$/', $params['storage'] ) ) {
		throw new Trasloco_Storage_Exception( __( 'Unable to locate storage path.', TRASLOCO_PLUGIN_NAME ) );
	}

	// Get storage path
	$storage = TRASLOCO_STORAGE_PATH . DIRECTORY_SEPARATOR . $params['storage'];
	if ( ! is_dir( $storage ) ) {
		mkdir( $storage );
	}

	return $storage;
}

/**
 * Get backup absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_backup_path( $params ) {
	if ( empty( $params['archive'] ) ) {
		throw new Trasloco_Archive_Exception( __( 'Unable to locate archive path.', TRASLOCO_PLUGIN_NAME ) );
	}

	// Validate archive path: no traversal, and only .wpress files
	if ( validate_file( $params['archive'] ) !== 0 || substr( $params['archive'], -7 ) !== '.wpress' ) {
		throw new Trasloco_Archive_Exception( __( 'Invalid archive path.', TRASLOCO_PLUGIN_NAME ) );
	}

	return TRASLOCO_BACKUPS_PATH . DIRECTORY_SEPARATOR . $params['archive'];
}

/**
 * Get archive absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_archive_path( $params ) {
	if ( empty( $params['archive'] ) ) {
		throw new Trasloco_Archive_Exception( __( 'Unable to locate archive path.', TRASLOCO_PLUGIN_NAME ) );
	}

	// Validate archive path: no traversal, and only .wpress files
	if ( validate_file( $params['archive'] ) !== 0 || substr( $params['archive'], -7 ) !== '.wpress' ) {
		throw new Trasloco_Archive_Exception( __( 'Invalid archive path.', TRASLOCO_PLUGIN_NAME ) );
	}

	// Get archive path
	if ( empty( $params['trasloco_manual_restore'] ) ) {
		return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . $params['archive'];
	}

	return trasloco_backup_path( $params );
}

/**
 * Get export log absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_export_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_EXPORT_NAME;
}

/**
 * Get import log absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_import_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_IMPORT_NAME;
}

/**
 * Get multipart.list absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_multipart_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_MULTIPART_NAME;
}

/**
 * Get filemap.list absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_filemap_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_FILEMAP_NAME;
}

/**
 * Get package.json absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_package_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_PACKAGE_NAME;
}

/**
 * Get multisite.json absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_multisite_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_MULTISITE_NAME;
}

/**
 * Get blogs.json absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_blogs_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_BLOGS_NAME;
}

/**
 * Get settings.json absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_settings_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_SETTINGS_NAME;
}

/**
 * Get database.sql absolute path
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_database_path( $params ) {
	return trasloco_storage_path( $params ) . DIRECTORY_SEPARATOR . TRASLOCO_DATABASE_NAME;
}

/**
 * Get error log absolute path
 *
 * @return string
 */
function trasloco_error_path() {
	return TRASLOCO_STORAGE_PATH . DIRECTORY_SEPARATOR . TRASLOCO_ERROR_NAME;
}

/**
 * Get WordPress content directory
 *
 * @param  string $path Relative path
 * @return string
 */
function trasloco_content_path( $path = null ) {
	if ( empty( $path ) ) {
		return WP_CONTENT_DIR;
	}

	return WP_CONTENT_DIR . DIRECTORY_SEPARATOR . $path;
}

/**
 * Get archive name
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_archive_name( $params ) {
	return basename( $params['archive'] );
}

/**
 * Get backup URL address
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_backup_url( $params ) {
	$archive = $params['archive'];
	trasloco_backup_path( array( 'archive' => $archive ) );
	$url = admin_url( 'admin-post.php?action=trasloco_download&archive=' . rawurlencode( $archive ) );
	// Background exports have no browser session; attach a login-bound nonce in the UI.
	return current_user_can( 'manage_options' ) ? wp_nonce_url( $url, 'trasloco_download_file' ) : $url;
}

/** Resolve only a basename produced by encrypting a Trasloco backup. */
function trasloco_encrypted_backup_path( $archive ) {
	if ( ! is_string( $archive ) ||
		! preg_match( '/^[A-Za-z0-9][A-Za-z0-9_.-]*\.wpress\.enc$/D', $archive ) ||
		strpos( $archive, '..' ) !== false ) {
		throw new Trasloco_Archive_Exception( __( 'Invalid encrypted archive path.', TRASLOCO_PLUGIN_NAME ) );
	}
	return TRASLOCO_BACKUPS_PATH . DIRECTORY_SEPARATOR . $archive;
}

/** Build an authenticated admin download link for a private encrypted backup. */
function trasloco_encrypted_backup_url( $archive ) {
	$path = trasloco_encrypted_backup_path( $archive );
	$url = admin_url( 'admin-post.php?action=trasloco_download&archive=' . rawurlencode( $archive ) );
	return current_user_can( 'manage_options' ) ? wp_nonce_url( $url, 'trasloco_download_file' ) : $url;
}

/**
 * Get archive size in bytes
 *
 * @param  array   $params Request parameters
 * @return integer
 */
function trasloco_archive_bytes( $params ) {
	return filesize( trasloco_archive_path( $params ) );
}

/**
 * Get backup size in bytes
 *
 * @param  array   $params Request parameters
 * @return integer
 */
function trasloco_backup_bytes( $params ) {
	return filesize( trasloco_backup_path( $params ) );
}

/**
 * Get database size in bytes
 *
 * @param  array   $params Request parameters
 * @return integer
 */
function trasloco_database_bytes( $params ) {
	return filesize( trasloco_database_path( $params ) );
}

/**
 * Get package size in bytes
 *
 * @param  array   $params Request parameters
 * @return integer
 */
function trasloco_package_bytes( $params ) {
	return filesize( trasloco_package_path( $params ) );
}

/**
 * Get multisite size in bytes
 *
 * @param  array   $params Request parameters
 * @return integer
 */
function trasloco_multisite_bytes( $params ) {
	return filesize( trasloco_multisite_path( $params ) );
}

/**
 * Get archive size as text
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_archive_size( $params ) {
	return size_format( filesize( trasloco_archive_path( $params ) ) );
}

/**
 * Get backup size as text
 *
 * @param  array  $params Request parameters
 * @return string
 */
function trasloco_backup_size( $params ) {
	return size_format( filesize( trasloco_backup_path( $params ) ) );
}

/**
 * Parse file size
 *
 * @param  string $size    File size
 * @param  string $default Default size
 * @return string
 */
function trasloco_parse_size( $size, $default = null ) {
	$suffixes = array(
		''  => 1,
		'k' => 1000,
		'm' => 1000000,
		'g' => 1000000000,
	);

	// Parse size format
	if ( preg_match( '/([0-9]+)\s*(k|m|g)?(b?(ytes?)?)/i', $size, $match ) ) {
		return $match[1] * $suffixes[ strtolower( $match[2] ) ];
	}

	return $default;
}

/**
 * Get current site name
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_site_name( $blog_id = null ) {
	return parse_url( get_site_url( $blog_id ), PHP_URL_HOST );
}

/**
 * Get archive file name
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_archive_file( $blog_id = null ) {
	$name = array();

	// Add domain
	$name[] = parse_url( get_site_url( $blog_id ), PHP_URL_HOST );

	// Add path
	if ( ( $path = explode( '/', (string) parse_url( get_site_url( $blog_id ), PHP_URL_PATH ) ) ) ) {
		foreach ( $path as $directory ) {
			if ( '' !== $directory ) {
				$name[] = $directory;
			}
		}
	}

	// Add year, month and day
	$name[] = date( 'Ymd' );

	// Add hours, minutes and seconds
	$name[] = date( 'His' );

	// Add a random code: backups are served from a public folder, so the name must not be guessable
	$name[] = wp_generate_password( 12, false );

	return sprintf( '%s.wpress', strtolower( implode( '-', $name ) ) );
}

/**
 * Get archive folder name
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_archive_folder( $blog_id = null ) {
	$name = array();

	// Add domain
	$name[] = parse_url( get_site_url( $blog_id ), PHP_URL_HOST );

	// Add path
	if ( ( $path = explode( '/', (string) parse_url( get_site_url( $blog_id ), PHP_URL_PATH ) ) ) ) {
		foreach ( $path as $directory ) {
			if ( '' !== $directory ) {
				$name[] = $directory;
			}
		}
	}

	return strtolower( implode( '-', $name ) );
}

/**
 * Get archive bucket name
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_archive_bucket( $blog_id = null ) {
	$name = array();

	// Add domain
	if ( ( $domain = explode( '.', parse_url( get_site_url( $blog_id ), PHP_URL_HOST ) ) ) ) {
		foreach ( $domain as $subdomain ) {
			if ( '' !== $subdomain ) {
				$name[] = $subdomain;
			}
		}
	}

	// Add path
	if ( ( $path = explode( '/', (string) parse_url( get_site_url( $blog_id ), PHP_URL_PATH ) ) ) ) {
		foreach ( $path as $directory ) {
			if ( '' !== $directory ) {
				$name[] = $directory;
			}
		}
	}

	return strtolower( implode( '-', $name ) );
}

/**
 * Get archive vault name
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_archive_vault( $blog_id = null ) {
	$name = array();

	// Add domain
	if ( ( $domain = explode( '.', parse_url( get_site_url( $blog_id ), PHP_URL_HOST ) ) ) ) {
		foreach ( $domain as $subdomain ) {
			if ( '' !== $subdomain ) {
				$name[] = $subdomain;
			}
		}
	}

	// Add path
	if ( ( $path = explode( '/', (string) parse_url( get_site_url( $blog_id ), PHP_URL_PATH ) ) ) ) {
		foreach ( $path as $directory ) {
			if ( '' !== $directory ) {
				$name[] = $directory;
			}
		}
	}

	return strtolower( implode( '-', $name ) );
}

/**
 * Get archive project name
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_archive_project( $blog_id = null ) {
	$name = array();

	// Add domain
	if ( ( $domain = explode( '.', parse_url( get_site_url( $blog_id ), PHP_URL_HOST ) ) ) ) {
		foreach ( $domain as $subdomain ) {
			if ( '' !== $subdomain ) {
				$name[] = $subdomain;
			}
		}
	}

	// Add path
	if ( ( $path = explode( '/', (string) parse_url( get_site_url( $blog_id ), PHP_URL_PATH ) ) ) ) {
		foreach ( $path as $directory ) {
			if ( '' !== $directory ) {
				$name[] = $directory;
			}
		}
	}

	return strtolower( implode( '-', $name ) );
}

/**
 * Get archive share name
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_archive_share( $blog_id = null ) {
	$name = array();

	// Add domain
	if ( ( $domain = explode( '.', parse_url( get_site_url( $blog_id ), PHP_URL_HOST ) ) ) ) {
		foreach ( $domain as $subdomain ) {
			if ( '' !== $subdomain ) {
				$name[] = $subdomain;
			}
		}
	}

	// Add path
	if ( ( $path = explode( '/', (string) parse_url( get_site_url( $blog_id ), PHP_URL_PATH ) ) ) ) {
		foreach ( $path as $directory ) {
			if ( '' !== $directory ) {
				$name[] = $directory;
			}
		}
	}

	return strtolower( implode( '-', $name ) );
}

/**
 * Get storage folder name
 *
 * @return string
 */
function trasloco_storage_folder() {
	return uniqid();
}

/**
 * Check whether blog ID is main site
 *
 * @param  integer $blog_id Blog ID
 * @return boolean
 */
function trasloco_main_site( $blog_id = null ) {
	return $blog_id === null || $blog_id === 0 || $blog_id === 1;
}

/**
 * Get sites absolute path by blog ID
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_sites_path( $blog_id = null ) {
	if ( trasloco_main_site( $blog_id ) ) {
		return TRASLOCO_UPLOADS_PATH;
	}

	return TRASLOCO_SITES_PATH . DIRECTORY_SEPARATOR . $blog_id;
}

/**
 * Get files absolute path by blog ID
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_files_path( $blog_id = null ) {
	if ( trasloco_main_site( $blog_id ) ) {
		return TRASLOCO_UPLOADS_PATH;
	}

	return TRASLOCO_BLOGSDIR_PATH . DIRECTORY_SEPARATOR . $blog_id . DIRECTORY_SEPARATOR . 'files';
}

/**
 * Get blogs.dir absolute path by blog ID
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_blogsdir_path( $blog_id = null ) {
	if ( trasloco_main_site( $blog_id ) ) {
		return '/wp-content/uploads/';
	}

	return "/wp-content/blogs.dir/{$blog_id}/files/";
}

/**
 * Get blogs.dir URL by blog ID
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_blogsdir_url( $blog_id = null ) {
	if ( trasloco_main_site( $blog_id ) ) {
		return get_site_url( $blog_id, '/wp-content/uploads/' );
	}

	return get_site_url( $blog_id, "/wp-content/blogs.dir/{$blog_id}/files/" );
}

/**
 * Get uploads absolute path by blog ID
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_uploads_path( $blog_id = null ) {
	if ( trasloco_main_site( $blog_id ) ) {
		return '/wp-content/uploads/';
	}

	return "/wp-content/uploads/sites/{$blog_id}/";
}

/**
 * Get uploads URL by blog ID
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_uploads_url( $blog_id = null ) {
	if ( trasloco_main_site( $blog_id ) ) {
		return get_site_url( $blog_id, '/wp-content/uploads/' );
	}

	return get_site_url( $blog_id, "/wp-content/uploads/sites/{$blog_id}/" );
}

/**
 * Get the table prefix placeholder by blog ID
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_table_placeholder( $blog_id = null ) {
	// Set base table prefix
	if ( trasloco_main_site( $blog_id ) ) {
		return TRASLOCO_TABLE_PREFIX;
	}

	return TRASLOCO_TABLE_PREFIX . $blog_id . '_';
}

/**
 * Get WordPress table prefix by blog ID
 *
 * @param  integer $blog_id Blog ID
 * @return string
 */
function trasloco_table_prefix( $blog_id = null ) {
	global $wpdb;

	// Set base table prefix
	if ( trasloco_main_site( $blog_id ) ) {
		return $wpdb->base_prefix;
	}

	return $wpdb->base_prefix . $blog_id . '_';
}

/**
 * Get default content filters
 *
 * @param  array $filters List of files and directories
 * @return array
 */
function trasloco_content_filters( $filters = array() ) {
	return array_merge( $filters, array(
		TRASLOCO_BACKUPS_NAME,
		TRASLOCO_PACKAGE_NAME,
		TRASLOCO_MULTISITE_NAME,
		TRASLOCO_DATABASE_NAME,
	) );
}

/**
 * Get default plugin filters
 *
 * @param  array $filters List of plugins
 * @return array
 */
function trasloco_plugin_filters( $filters = array() ) {
	// This plugin
	if ( defined( 'TRASLOCO_PLUGIN_BASENAME' ) ) {
		$filters[] = 'plugins' . DIRECTORY_SEPARATOR . dirname( TRASLOCO_PLUGIN_BASENAME );
	} else {
		$filters[] = 'plugins' . DIRECTORY_SEPARATOR . 'trasloco';
	}


	return $filters;
}

/**
 * Get active plugins that belong to Trasloco
 *
 * @return array
 */
function trasloco_active_own_plugins( $plugins = array() ) {
	// This plugin
	if ( defined( 'TRASLOCO_PLUGIN_BASENAME' ) ) {
		$plugins[] = TRASLOCO_PLUGIN_BASENAME;
	}


	return $plugins;
}

/**
 * Get active sitewide plugins
 *
 * @return array
 */
function trasloco_active_sitewide_plugins() {
	return array_keys( get_site_option( TRASLOCO_ACTIVE_SITEWIDE_PLUGINS, array() ) );
}

/**
 * Get active plugins
 *
 * @return array
 */
function trasloco_active_plugins() {
	return array_values( get_option( TRASLOCO_ACTIVE_PLUGINS, array() ) );
}

/**
 * Set active sitewide plugins (inspired by WordPress activate_plugins() function)
 *
 * @param  array   $plugins List of plugins
 * @return boolean
 */
function trasloco_activate_sitewide_plugins( $plugins ) {
	$current = get_site_option( TRASLOCO_ACTIVE_SITEWIDE_PLUGINS, array() );

	// Add plugins
	foreach ( $plugins as $plugin ) {
		if ( ! isset( $current[ $plugin ] ) && ! is_wp_error( validate_plugin( $plugin ) ) ) {
			$current[ $plugin ] = time();
		}
	}

	return update_site_option( TRASLOCO_ACTIVE_SITEWIDE_PLUGINS, $current );
}

/**
 * Set active plugins (inspired by WordPress activate_plugins() function)
 *
 * @param  array   $plugins List of plugins
 * @return boolean
 */
function trasloco_activate_plugins( $plugins ) {
	$current = get_option( TRASLOCO_ACTIVE_PLUGINS, array() );

	// Add plugins
	foreach ( $plugins as $plugin ) {
		if ( ! in_array( $plugin, $current ) && ! is_wp_error( validate_plugin( $plugin ) ) ) {
			$current[] = $plugin;
		}
	}

	sort( $current );

	return update_option( TRASLOCO_ACTIVE_PLUGINS, $current );
}

/**
 * Get active template
 *
 * @return string
 */
function trasloco_active_template() {
	return get_option( TRASLOCO_ACTIVE_TEMPLATE );
}

/**
 * Get active stylesheet
 *
 * @return string
 */
function trasloco_active_stylesheet() {
	return get_option( TRASLOCO_ACTIVE_STYLESHEET );
}

/**
 * Set active template
 *
 * @param  string  $template Template name
 * @return boolean
 */
function trasloco_activate_template( $template ) {
	return update_option( TRASLOCO_ACTIVE_TEMPLATE, $template );
}

/**
 * Set active stylesheet
 *
 * @param  string  $stylesheet Stylesheet name
 * @return boolean
 */
function trasloco_activate_stylesheet( $stylesheet ) {
	return update_option( TRASLOCO_ACTIVE_STYLESHEET, $stylesheet );
}

/**
 * Set inactive sitewide plugins (inspired by WordPress deactivate_plugins() function)
 *
 * @param  array   $plugins List of plugins
 * @return boolean
 */
function trasloco_deactivate_sitewide_plugins( $plugins ) {
	$current = get_site_option( TRASLOCO_ACTIVE_SITEWIDE_PLUGINS, array() );

	// Add plugins
	foreach ( $plugins as $plugin ) {
		if ( isset( $current[ $plugin ] ) ) {
			unset( $current[ $plugin ] );
		}
	}

	return update_site_option( TRASLOCO_ACTIVE_SITEWIDE_PLUGINS, $current );
}


/**
 * Set inactive plugins (inspired by WordPress deactivate_plugins() function)
 *
 * @param  array   $plugins List of plugins
 * @return boolean
 */
function trasloco_deactivate_plugins( $plugins ) {
	$current = get_option( TRASLOCO_ACTIVE_PLUGINS, array() );

	// Remove plugins
	foreach ( $plugins as $plugin ) {
		if ( ( $key = array_search( $plugin, $current ) ) !== false ) {
			unset( $current[ $key ] );
		}
	}

	sort( $current );

	return update_option( TRASLOCO_ACTIVE_PLUGINS, $current );
}

/**
 * Deactivate Jetpack modules
 *
 * @param  array   $modules List of modules
 * @return boolean
 */
function trasloco_deactivate_jetpack_modules( $modules ) {
	$current = get_option( TRASLOCO_JETPACK_ACTIVE_MODULES, array() );

	// Remove modules
	foreach ( $modules as $module ) {
		if ( ( $key = array_search( $module, $current ) ) !== false ) {
			unset( $current[ $key ] );
		}
	}

	sort( $current );

	return update_option( TRASLOCO_JETPACK_ACTIVE_MODULES, $current );
}

/**
 * Discover plugin basename
 *
 * @param  string $basename Plugin basename
 * @return string
 */
function trasloco_discover_plugin_basename( $basename ) {
	if ( ( $plugins = get_plugins() ) ) {
		foreach ( $plugins as $plugin => $info ) {
			if ( strpos( dirname( $plugin ), dirname( $basename ) ) !== false ) {
				if ( basename( $plugin ) === basename( $basename ) ) {
					return $plugin;
				}
			}
		}
	}

	return $basename;
}

/**
 * Validate plugin basename
 *
 * @param  string  $basename Plugin basename
 * @return boolean
 */
function trasloco_validate_plugin_basename( $basename ) {
	if ( ( $plugins = get_plugins() ) ) {
		foreach ( $plugins as $plugin => $info ) {
			if ( $plugin === $basename ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Validate theme basename
 *
 * @param  string  $basename Theme basename
 * @return boolean
 */
function trasloco_validate_theme_basename( $basename ) {
	if ( ( $themes = search_theme_directories() ) ) {
		foreach ( $themes as $theme => $info ) {
			if ( $info['theme_file'] === $basename ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Flush WP options cache
 *
 * @return void
 */
function trasloco_cache_flush() {
	// Initialize WP cache
	wp_cache_init();

	// Flush WP cache
	wp_cache_flush();

	// Set WP cache
	wp_cache_set( 'alloptions', array(), 'options' );
	wp_cache_set( 'notoptions', array(), 'options' );

	// Delete WP cache
	wp_cache_delete( 'alloptions', 'options' );
	wp_cache_delete( 'notoptions', 'options' );

	// Remove WP filters
	remove_all_filters( 'sanitize_option_siteurl' );
	remove_all_filters( 'sanitize_option_home' );
}

/**
 * Set URL scheme
 *
 * @param  string $url    URL value
 * @param  string $scheme URL scheme
 * @return string
 */
function trasloco_url_scheme( $url, $scheme = '' ) {
	if ( empty( $scheme ) ) {
		return preg_replace( '#^\w+://#', '//', $url );
	}

	return preg_replace( '#^\w+://#', $scheme . '://', $url );
}

/**
 * Opens a file in specified mode
 *
 * @param  string   $file Path to the file to open
 * @param  string   $mode Mode in which to open the file
 * @return resource
 * @throws Trasloco_Not_Accessible_Exception
 */
function trasloco_open( $file, $mode ) {
	$file_handle = @fopen( $file, $mode );
	if ( false === $file_handle ) {
		throw new Trasloco_Not_Accessible_Exception( sprintf( __( 'Unable to open %s with mode %s.', TRASLOCO_PLUGIN_NAME ), $file, $mode ) );
	}

	return $file_handle;
}

/**
 * Write contents to a file
 *
 * @param  resource $handle  File handle to write to
 * @param  string   $content Contents to write to the file
 * @return integer
 * @throws Trasloco_Not_Writable_Exception
 * @throws Trasloco_Quota_Exceeded_Exception
 */
function trasloco_write( $handle, $content ) {
	$write_result = @fwrite( $handle, $content );
	if ( false === $write_result ) {
		if ( ( $meta = stream_get_meta_data( $handle ) ) ) {
			throw new Trasloco_Not_Writable_Exception( sprintf( __( 'Unable to write to: %s.', TRASLOCO_PLUGIN_NAME ), $meta['uri'] ) );
		}
	} elseif ( strlen( $content ) !== $write_result ) {
		if ( ( $meta = stream_get_meta_data( $handle ) ) ) {
			throw new Trasloco_Quota_Exceeded_Exception( sprintf( __( 'Out of disk space. Unable to write to: %s.', TRASLOCO_PLUGIN_NAME ), $meta['uri'] ) );
		}
	}

	return $write_result;
}

/**
 * Read contents from a file
 *
 * @param  resource $handle   File handle to read from
 * @param  string   $filesize File size
 * @return integer
 * @throws Trasloco_Not_Readable_Exception
 */
function trasloco_read( $handle, $filesize ) {
	$read_result = @fread( $handle, $filesize );
	if ( false === $read_result ) {
		if ( ( $meta = stream_get_meta_data( $handle ) ) ) {
			throw new Trasloco_Not_Readable_Exception( sprintf( __( 'Unable to read file: %s.', TRASLOCO_PLUGIN_NAME ), $meta['uri'] ) );
		}
	}

	return $read_result;
}

/**
 * Seeks on a file pointer
 *
 * @param  string  $handle File handle to seeks
 * @return integer
 */
function trasloco_seek( $handle, $offset, $mode = SEEK_SET ) {
	$seek_result = @fseek( $handle, $offset, $mode );
	if ( -1 === $seek_result ) {
		if ( ( $meta = stream_get_meta_data( $handle ) ) ) {
			throw new Trasloco_Not_Seekable_Exception( sprintf( __( 'Unable to seek to offset %d on %s.', TRASLOCO_PLUGIN_NAME ), $offset, $meta['uri'] ) );
		}
	}

	return $seek_result;
}

/**
 * Tells on a file pointer
 *
 * @param  string  $handle File handle to tells
 * @return integer
 */
function trasloco_tell( $handle ) {
	$tell_result = @ftell( $handle );
	if ( false === $tell_result ) {
		if ( ( $meta = stream_get_meta_data( $handle ) ) ) {
			throw new Trasloco_Not_Tellable_Exception( sprintf( __( 'Unable to get current pointer position of %s.', TRASLOCO_PLUGIN_NAME ), $meta['uri'] ) );
		}
	}

	return $tell_result;
}

/**
 * Closes a file handle
 *
 * @param  resource $handle File handle to close
 * @return boolean
 */
function trasloco_close( $handle ) {
	return @fclose( $handle );
}

/**
 * Deletes a file
 *
 * @param  string  $file Path to file to delete
 * @return boolean
 */
function trasloco_unlink( $file ) {
	return @unlink( $file );
}

/**
 * Sets modification time of a file
 *
 * @param  string  $file Path to file to change modification time
 * @param  integer $time File modification time
 * @return boolean
 */
function trasloco_touch( $file, $mtime ) {
	return @touch( $file, $mtime );
}

/**
 * Changes file mode
 *
 * @param  string  $file Path to file to change mode
 * @param  integer $time File mode
 * @return boolean
 */
function trasloco_chmod( $file, $mode ) {
	return @chmod( $file, $mode );
}

/**
 * Copies one file's contents to another
 *
 * @param  string $source_file      File to copy the contents from
 * @param  string $destination_file File to copy the contents to
 */
function trasloco_copy( $source_file, $destination_file ) {
	$source_handle      = trasloco_open( $source_file, 'rb' );
	$destination_handle = trasloco_open( $destination_file, 'ab' );
	while ( $buffer = trasloco_read( $source_handle, 4096 ) ) {
		trasloco_write( $destination_handle, $buffer );
	}
	trasloco_close( $source_handle );
	trasloco_close( $destination_handle );
}

/**
 * Get the size of file in bytes
 *
 * This method supports files > 2GB on PHP x86
 *
 * @param string  $file_path Path to the file
 * @param boolean $as_string Return the filesize as string instead of BigInteger
 *
 * @return mixed Math_BigInteger|string|null
 */
function trasloco_filesize( $file_path, $as_string = true ) {
	$chunk_size = 2000000; // 2MB
	$file_size  = new Math_BigInteger( 0 );

	try {
		$file_handle = trasloco_open( $file_path, 'rb' );

		while ( ! feof( $file_handle ) ) {
			$bytes     = trasloco_read( $file_handle, $chunk_size );
			$file_size = $file_size->add( new Math_BigInteger( strlen( $bytes ) ) );
		}

		trasloco_close( $file_handle );

		return $as_string ? $file_size->toString() : $file_size;
	} catch ( Exception $e ) {
		return null;
	}
}

/**
 * Return the smaller of two numbers
 *
 * @param Math_BigInteger $a First number
 * @param Math_BigInteger $b Second number
 *
 * @return Math_BigInteger
 */
function trasloco_find_smaller_number( Math_BigInteger $a, Math_BigInteger $b ) {
	if ( $a->compare( $b ) === -1 ) {
		return $a;
	}

	return $b;
}

/**
 * Check whether file size is supported by current PHP version
 *
 * @param  string  $file         Path to file
 * @param  integer $php_int_size Size of PHP integer
 * @return boolean $php_int_max  Max value of PHP integer
 */
function trasloco_is_filesize_supported( $file, $php_int_size = PHP_INT_SIZE, $php_int_max = PHP_INT_MAX ) {
	$size_result = true;

	// Check whether file size is less than 2GB in PHP 32bits
	if ( $php_int_size === 4 ) {
		if ( ( $file_handle = @fopen( $file, 'r' ) ) ) {
			if ( @fseek( $file_handle, $php_int_max, SEEK_SET ) !== -1 ) {
				if ( @fgetc( $file_handle ) !== false ) {
					$size_result = false;
				}
			}

			@fclose( $file_handle );
		}
	}

	return $size_result;
}

/**
 * Wrapper around fseek
 *
 * This function works with offsets that are > PHP_INT_MAX
 *
 * @param resource        $file_handle Handle to the file
 * @param Math_BigInteger $offset      Offset of the file
 */
function trasloco_fseek( $file_handle, Math_BigInteger $offset ) {
	$chunk_size = trasloco_find_smaller_number( new Math_BigInteger( 2000000 ), $offset );
	while ( ! feof( $file_handle ) && $offset->toString() != '0' ) {
		$bytes      = trasloco_read( $file_handle, $chunk_size->toInteger() );
		$offset     = $offset->subtract( new Math_BigInteger( strlen( $bytes ) ) );
		$chunk_size = trasloco_find_smaller_number( $chunk_size, $offset );
	}
}

/**
 * Verify secret key
 *
 * @param  string  $secret_key Secret key
 * @return boolean
 * @throws Trasloco_Not_Valid_Secret_Key_Exception
 */

/** Issue a short-lived action-scoped token. Background migration requests can
 * outlive the destination WordPress admin session when users are replaced. */
/**
 * Encrypt staging HTTP Basic credentials in the options table with WP salts.
 * Never fall back to persisting plaintext if OpenSSL is unavailable.
 */
function trasloco_encrypt_http_password( $password ) {
	if ( ! function_exists( 'openssl_encrypt' ) || ! is_string( $password ) ) {
		return false;
	}
	$iv = random_bytes( 12 );
	$tag = '';
	$key = hash( 'sha256', wp_salt( 'auth' ) . '|trasloco-http-basic', true );
	$encrypted = openssl_encrypt( $password, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag );
	if ( $encrypted === false ) {
		return false;
	}
	return 'v1:' . base64_encode( $iv . $tag . $encrypted );
}

/** Read a credential encrypted for the current WordPress installation. */
function trasloco_get_http_password() {
	$stored = get_option( TRASLOCO_AUTH_PASSWORD );
	if ( ! is_string( $stored ) || substr( $stored, 0, 3 ) !== 'v1:' || ! function_exists( 'openssl_decrypt' ) ) {
		return '';
	}
	$payload = base64_decode( substr( $stored, 3 ), true );
	if ( $payload === false || strlen( $payload ) < 28 ) {
		return '';
	}
	$key = hash( 'sha256', wp_salt( 'auth' ) . '|trasloco-http-basic', true );
	$decrypted = openssl_decrypt( substr( $payload, 28 ), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr( $payload, 0, 12 ), substr( $payload, 12, 16 ) );
	return is_string( $decrypted ) ? $decrypted : '';
}

function trasloco_issue_operation_token( $operation ) {
	if ( ! current_user_can( 'manage_options' ) || ! in_array( $operation, array( 'export', 'import', 'backups' ), true ) ) {
		return '';
	}
	$expires = time() + 4 * HOUR_IN_SECONDS;
	$key = (string) get_option( TRASLOCO_SECRET_KEY );
	return 'v1.' . $expires . '.' . hash_hmac( 'sha256', $operation . '|' . $expires, wp_salt( 'auth' ) . '|' . $key );
}
/** Authenticate one named migration operation without exposing the site secret. */
function trasloco_verify_operation_token( $token, $operation ) {
	if ( ! is_string( $token ) || ! in_array( $operation, array( 'export', 'import', 'backups' ), true ) ||
		! preg_match( '/^v1\\.(\\d{10})\\.([a-f0-9]{64})$/D', $token, $parts ) ) {
		throw new Trasloco_Not_Valid_Secret_Key_Exception( __( 'This page is out of date, so the request was refused for security. Refresh the page and try again.', TRASLOCO_PLUGIN_NAME ) );
	}
	$expires = (int) $parts[1];
	if ( $expires < time() || $expires > time() + 4 * HOUR_IN_SECONDS ) {
		throw new Trasloco_Not_Valid_Secret_Key_Exception( __( 'This page is out of date, so the request was refused for security. Refresh the page and try again.', TRASLOCO_PLUGIN_NAME ) );
	}
	$key = (string) get_option( TRASLOCO_SECRET_KEY );
	if ( $key === '' || ! hash_equals( hash_hmac( 'sha256', $operation . '|' . $expires, wp_salt( 'auth' ) . '|' . $key ), $parts[2] ) ) {
		throw new Trasloco_Not_Valid_Secret_Key_Exception( __( 'This page is out of date, so the request was refused for security. Refresh the page and try again.', TRASLOCO_PLUGIN_NAME ) );
	}
	return true;
}

function trasloco_verify_secret_key( $secret_key ) {
	$expected = (string) get_option( TRASLOCO_SECRET_KEY );
	if ( $expected === '' || ! is_string( $secret_key ) || ! hash_equals( $expected, $secret_key ) ) {
		throw new Trasloco_Not_Valid_Secret_Key_Exception( __( 'This page is out of date, so the request was refused for security. Refresh the page and try again.', TRASLOCO_PLUGIN_NAME ) );
	}

	return true;
}

/**
 * Is scheduled backup?
 *
 * @return boolean
 */
function trasloco_is_scheduled_backup() {
	if ( isset( $_GET['trasloco_manual_export'] ) || isset( $_POST['trasloco_manual_export'] ) ) {
		return false;
	}

	if ( isset( $_GET['trasloco_manual_import'] ) || isset( $_POST['trasloco_manual_import'] ) ) {
		return false;
	}

	if ( isset( $_GET['trasloco_manual_restore'] ) || isset( $_POST['trasloco_manual_restore'] ) ) {
		return false;
	}

	return true;
}

/**
 * PHP setup environment
 *
 * @return void
 */
function trasloco_setup_environment() {
	// Set whether a client disconnect should abort script execution
	@ignore_user_abort( true );

	// Set maximum execution time
	@set_time_limit( 0 );

	// Set maximum time in seconds a script is allowed to parse input data
	@ini_set( 'max_input_time', '-1' );

	// Set maximum backtracking steps
	@ini_set( 'pcre.backtrack_limit', PHP_INT_MAX );

	// Set binary safe encoding
	if ( @function_exists( 'mb_internal_encoding' ) && ( @ini_get( 'mbstring.func_overload' ) & 2 ) ) {
		@mb_internal_encoding( 'ISO-8859-1' );
	}

	// Set error handler
	@set_error_handler( 'Trasloco_Handler::error' );

	// Set shutdown handler
	@register_shutdown_function( 'Trasloco_Handler::shutdown' );
}

/**
 * Export options shown on the Export page and explained on the Guide page
 *
 * Each group has a title and a list of options. Each option key is the form
 * field name (options[key]); label and help are shown to the user.
 *
 * @return array
 */
function trasloco_export_option_groups() {
	return array(
		array(
			'title'   => __( 'Content', TRASLOCO_PLUGIN_NAME ),
			'options' => array(
				'no_spam_comments'  => array(
					'label' => __( 'Leave out spam comments', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'Comments that WordPress or an anti-spam plugin marked as spam. Nobody reads them, and there can be thousands.', TRASLOCO_PLUGIN_NAME ),
				),
				'no_post_revisions' => array(
					'label' => __( 'Leave out post revisions', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'Every time you save a post or a page, WordPress keeps the previous version as a revision. The current version is always exported; only the old copies are left out.', TRASLOCO_PLUGIN_NAME ),
				),
				'no_media'          => array(
					'label' => __( 'Leave out the media library', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'Images, PDFs and every other file uploaded to the site (the wp-content/uploads folder). Without them the new site shows broken images, unless you copy the files in another way.', TRASLOCO_PLUGIN_NAME ),
				),
			),
		),
		array(
			'title'   => __( 'Design and features', TRASLOCO_PLUGIN_NAME ),
			'options' => array(
				'no_themes'           => array(
					'label' => __( 'Leave out all themes', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'The theme decides how the site looks. Leave themes out only if the new site already has exactly the same theme installed.', TRASLOCO_PLUGIN_NAME ),
				),
				'no_inactive_themes'  => array(
					'label' => __( 'Leave out inactive themes', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'Themes that are installed but not in use. The active theme, and its parent theme if it has one, is still exported.', TRASLOCO_PLUGIN_NAME ),
				),
				'no_plugins'          => array(
					'label' => __( 'Leave out all plugins', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'Plugins add features such as forms, shops or SEO. Leave them out only if the new site already has the same plugins installed.', TRASLOCO_PLUGIN_NAME ),
				),
				'no_inactive_plugins' => array(
					'label' => __( 'Leave out inactive plugins', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'Plugins that are installed but switched off. Active plugins are still exported.', TRASLOCO_PLUGIN_NAME ),
				),
				'no_muplugins'        => array(
					'label' => __( 'Leave out must-use plugins', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'Special plugins in the wp-content/mu-plugins folder: they are always on and do not appear in the normal plugin list. Hosting companies often put their own tools there, so leave them out when you move to a different hosting company.', TRASLOCO_PLUGIN_NAME ),
				),
			),
		),
		array(
			'title'   => __( 'Other', TRASLOCO_PLUGIN_NAME ),
			'options' => array(
				'no_cache'         => array(
					'label' => __( 'Leave out the cache', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'Temporary copies of pages that caching plugins keep in the wp-content/cache folder. They are rebuilt on their own, so leaving them out is safe and makes the file smaller.', TRASLOCO_PLUGIN_NAME ),
				),
				'no_database'      => array(
					'label' => __( 'Leave out the database', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'The database holds posts, pages, comments, users and settings. Without it the file contains only files (media, themes, plugins), and importing it does not change the content of the other site. Use it only to copy files between two sites that already have the same content.', TRASLOCO_PLUGIN_NAME ),
				),
				'no_email_replace' => array(
					'label' => __( 'Keep email addresses unchanged', TRASLOCO_PLUGIN_NAME ),
					'help'  => __( 'When the site moves to a new domain, the import also changes email addresses on the old domain: info@old-site.com becomes info@new-site.com. Tick this to keep them as they are, for example when you copy a live site to a test address.', TRASLOCO_PLUGIN_NAME ),
				),
			),
		),
	);
}

/**
 * Message shown in the progress window when an export or import stops
 *
 * Low-level file errors are technical: put a plain explanation first and the
 * original message after it as "Technical details".
 *
 * @param  Exception $e       The error
 * @param  string    $context export or import
 * @return string
 */
function trasloco_error_message( $e, $context ) {
	$file_errors = array(
		'Trasloco_Not_Accessible_Exception',
		'Trasloco_Not_Seekable_Exception',
		'Trasloco_Not_Tellable_Exception',
		'Trasloco_Not_Readable_Exception',
		'Trasloco_Not_Writable_Exception',
		'Trasloco_Not_Truncatable_Exception',
		'Trasloco_Not_Closable_Exception',
		'Trasloco_Not_Directory_Exception',
	);

	$plain = '';
	if ( $e instanceof Trasloco_Quota_Exceeded_Exception ) {
		$plain = __( 'The server is out of disk space. Delete the backups you no longer need in Trasloco → Backups, or ask your hosting company for more space, then try again.', TRASLOCO_PLUGIN_NAME );
	} elseif ( in_array( get_class( $e ), $file_errors, true ) ) {
		$plain = __( 'Trasloco could not read or write a file on the server. Ask your hosting company to let the web server write in the wp-content folder, then try again.', TRASLOCO_PLUGIN_NAME );
	}

	if ( 'import' === $context ) {
		$after = __( 'If this happened after you clicked Replace site, this site may be only partly replaced: refresh the page and import the same file again.', TRASLOCO_PLUGIN_NAME );
	} else {
		$after = __( 'Your site has not changed. Refresh the page and try again.', TRASLOCO_PLUGIN_NAME );
	}

	$tags = array( 'strong' => array(), 'code' => array(), 'br' => array() );
	if ( $plain ) {
		$html  = '<span class="tr-para">' . esc_html( $plain ) . '</span>';
		$html .= '<span class="tr-para tr-tech">' . esc_html__( 'Technical details:', TRASLOCO_PLUGIN_NAME ) . ' ' . esc_html( $e->getMessage() ) . '</span>';
	} else {
		$html = '<span class="tr-para">' . wp_kses( $e->getMessage(), $tags ) . '</span>';
	}

	return $html . '<span class="tr-para">' . esc_html( $after ) . '</span>';
}
