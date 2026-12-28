/**
 * Custom blocks JavaScript for the headless WooCommerce theme.
 */

( function() {
  const { registerBlockType } = wp.blocks;
  const { useState } = wp.element;
  const { PanelBody, TextControl, Button } = wp.components;

  // Product Card block for marketplace listings
  registerBlockType( 'the-super-ninety-four/product-card', {
    title: 'Product Card',
    icon: 'store',
    category: 'woocommerce',
    attributes: {
      productId: {
        type: 'number',
      },
      showImage: {
        type: 'boolean',
        default: true,
      },
      showTitle: {
        type: 'boolean',
        default: true,
      },
      showPrice: {
        type: 'boolean',
        default: true,
      },
    },
    edit: function( { attributes, setAttributes } ) {
      return wp.element.createElement( 'div', null,
        wp.element.createElement( PanelBody, { title: 'Product Card Settings' },
          wp.element.createElement( TextControl, {
            label: 'Product ID',
            value: attributes.productId,
            onChange: ( value ) => setAttributes( { productId: parseInt( value, 10 ) || 0 } ),
          } ),
          wp.element.createElement( 'label', null,
            wp.element.createElement( 'input', {
              type: 'checkbox',
              checked: attributes.showImage,
              onChange: () => setAttributes( { showImage: !attributes.showImage } ),
            } ),
            ' Show Image'
          ),
          wp.element.createElement( 'label', null,
            wp.element.createElement( 'input', {
              type: 'checkbox',
              checked: attributes.showTitle,
              onChange: () => setAttributes( { showTitle: !attributes.showTitle } ),
            } ),
            ' Show Title'
          ),
          wp.element.createElement( 'label', null,
            wp.element.createElement( 'input', {
              type: 'checkbox',
              checked: attributes.showPrice,
              onChange: () => setAttributes( { showPrice: !attributes.showPrice } ),
            } ),
            ' Show Price'
          )
        )
      );
    },
    save: function() {
      return null;
    },
  } );
} )();
