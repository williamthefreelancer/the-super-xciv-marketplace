/**
 * Frontend JavaScript for headless WooCommerce theme.
 * Handles cart interactions, API calls to Nuxt, and WooCommerce block enhancements.
 */

( function() {
  const apiRoot = window.wpApiSettings ? window.wpApiSettings.root : '';

  // Initialize cart quantity badge
  function updateCartBadge() {
    const badge = document.querySelector( '.cart-badge' );
    if ( ! badge ) return;
    // Cart count fetched via WPGraphQL or WooCommerce REST API
    fetch( apiRoot + '/wc/v3/cart', {
      credentials: 'include',
    } )
      .then( ( res ) => res.json() )
      .then( ( data ) => {
        badge.textContent = data.count || 0;
      } )
      .catch( () => {} );
  }

  // Add to cart via AJAX
  function addToCart( productId, button ) {
    const formData = new FormData();
    formData.append( 'product_id', productId );
    formData.append( 'quantity', 1 );

    fetch( apiRoot + '/?wc-ajax=add_to_cart', {
      method: 'POST',
      credentials: 'include',
      body: formData,
    } )
      .then( ( res ) => res.json() )
      .then( ( data ) => {
        if ( data.success ) {
          button.textContent = 'Added';
          updateCartBadge();
        }
      } )
      .catch( () => {} );
  }

  // Wire up add-to-cart buttons
  document.addEventListener( 'click', ( event ) => {
    const btn = event.target.closest( '[data-add-to-cart]' );
    if ( btn ) {
      event.preventDefault();
      const productId = btn.getAttribute( 'data-add-to-cart' );
      addToCart( parseInt( productId, 10 ), btn );
    }
  } );

  // Initialize on load
  updateCartBadge();
} )();
