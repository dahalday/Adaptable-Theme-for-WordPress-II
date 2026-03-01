/**
 * CME Classic – Customizer Live Preview
 * Updates the page in real-time as settings change in the Customizer panel.
 */
( function( $ ) {
    'use strict';

    // Site title → navbar brand text (when no logo is set)
    wp.customize( 'blogname', function( value ) {
        value.bind( function( newval ) {
            $( '#site-title' ).text( newval );
        } );
    } );

    // Navbar brand override text
    wp.customize( 'cme_navbar_brand_text', function( value ) {
        value.bind( function( newval ) {
            var label = newval.trim() !== '' ? newval : wp.customize( 'blogname' ).get();
            $( '#site-title' ).text( label );
        } );
    } );

    // Primary / link color
    wp.customize( 'cme_primary_color', function( value ) {
        value.bind( function( newval ) {
            var styleId = 'cme-customizer-live-css';
            var $style  = $( '#' + styleId );
            var css     = ':root { --primary: ' + newval + '; --link-color: ' + newval + '; }';

            if ( $style.length ) {
                $style.text( css );
            } else {
                $( 'head' ).append( '<style id="' + styleId + '">' + css + '</style>' );
            }
        } );
    } );

} )( jQuery );
