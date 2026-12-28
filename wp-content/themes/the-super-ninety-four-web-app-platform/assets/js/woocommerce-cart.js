/**
 * WooCommerce Cart & Checkout JavaScript for TSN theme.
 */

( function() {
  'use strict';

  var apiRoot = tsnWooCommerce ? tsnWooCommerce.cartUrl : '';
  var updateCartNonce = tsnWooCommerce ? tsnWooCommerce.updateCartNonce : '';

  // Update cart quantity via AJAX
  function updateCartQuantity( cartItemKey, quantity ) {
    var data = {
      action: 'tsn_update_cart_quantity',
      cart_item_key: cartItemKey,
      quantity: quantity,
      security: updateCartNonce,
    };

    fetch( tsnFrontend.ajaxUrl, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: new URLSearchParams( data ),
    } )
      .then( function( res ) { return res.json(); } )
      .then( function( data ) {
        if ( data.success ) {
          location.reload();
        }
      } )
      .catch( function() {} );
  }

  // Remove item from cart via AJAX
  function removeFromCart( cartItemKey ) {
    var data = {
      action: 'tsn_remove_from_cart',
      cart_item_key: cartItemKey,
      security: updateCartNonce,
    };

    fetch( tsnFrontend.ajaxUrl, {
      method: 'POST',
      credentials: 'include',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
      },
      body: new URLSearchParams( data ),
    } )
      .then( function( res ) { return res.json(); } )
      .then( function( data ) {
        if ( data.success ) {
          location.reload();
        }
      } )
      .catch( function() {} );
  }

  // Wire up quantity inputs on cart page
  document.addEventListener( 'DOMContentLoaded', function() {
    var quantityInputs = document.querySelectorAll( '.cart .input-text.qty' );
    quantityInputs.forEach( function( input ) {
      input.addEventListener( 'change', function() {
        var row = input.closest( 'tr' );
        var cartItemKey = row.querySelector( '[name="cart_item_key"]' );
        if ( cartItemKey ) {
          updateCartQuantity( cartItemKey.value, input.value );
        }
      } );
    } );

    // Wire up remove buttons
    var removeButtons = document.querySelectorAll( '.cart a.remove, .checkout a.remove' );
    removeButtons.forEach( function( btn ) {
      btn.addEventListener( 'click', function( event ) {
        event.preventDefault();
        var cartItemKey = btn.getAttribute( 'data-cart_item_key' );
        if ( cartItemKey ) {
          removeFromCart( cartItemKey );
        }
      } );
    } );
  } );
} )();
