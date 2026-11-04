$src    = ABSPATH . '__REMOTE__';
$dest   = WP_CONTENT_DIR . '/__KIND__';
$target = $dest . '/__NAME__';

function el_read( $f ) { $h = fopen( $f, 'rb' ); $c = stream_get_contents( $h ); fclose( $h ); return $c; }
function el_write( $f, $c ) { global $wp_filesystem; WP_Filesystem(); return $wp_filesystem->put_contents( $f, $c ); }

require_once ABSPATH . 'wp-admin/includes/file.php';

// Keep the JSON files ACF writes at runtime.
$keep = [];
if ( is_dir( $target . '/acf-json' ) ) {
	foreach ( glob( $target . '/acf-json/*.json' ) as $f ) { $keep[ basename( $f ) ] = el_read( $f ); }
}

$tgz = $src;

if ( is_dir( $target ) ) { global $wp_filesystem; WP_Filesystem(); $wp_filesystem->delete( $target, true ); }
$tar = new PharData( $tgz );
$tar->extractTo( $dest, null, true );
unset( $tar );
unlink( $tgz );

foreach ( $keep as $n => $c ) {
	if ( ! file_exists( $target . '/acf-json/' . $n ) ) { wp_mkdir_p( $target . '/acf-json' ); el_write( $target . '/acf-json/' . $n, $c ); }
}
if ( function_exists( 'opcache_reset' ) ) { opcache_reset(); }
$files = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $target, FilesystemIterator::SKIP_DOTS ) );
$lint = [];
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $target, FilesystemIterator::SKIP_DOTS ) ) as $f ) {
	if ( 'php' !== $f->getExtension() ) { continue; }
	try { token_get_all( el_read( $f->getPathname() ), TOKEN_PARSE ); } catch ( ParseError $e ) { $lint[] = substr( $f->getPathname(), strlen( $target ) ) . ':' . $e->getLine() . ' ' . $e->getMessage(); }
}
return [ 'deployed' => $target, 'files' => iterator_count( $files ), 'lint_errors' => $lint ];
