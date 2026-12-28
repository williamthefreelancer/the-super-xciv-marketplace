/**
 * Product Card block editor.
 */

( function() {
  const { registerBlockType } = wp.blocks;
  const { useState } = wp.element;
  const { PanelBody, TextControl, ToggleControl } = wp.components;

  const metadata = wp.blocks.registerBlockType || function() {};

  const block = {
    title: 'Product Card',
    icon: 'store',
    category: 'woocommerce',
    attributes: {
      productId: { type: 'number', default: 0 },
      showImage: { type: 'boolean', default: true },
      showTitle: { type: 'boolean', default: true },
      showPrice: { type: 'boolean', default: true },
    },
    edit: function( { attributes, setAttributes } ) {
      return wp.element.createElement( 'div', { className: 'wp-block-the-super-ninety-four-product-card' },
        wp.element.createElement( PanelBody, { title: 'Product Card Settings', initialOpen: true },
          wp.element.createElement( TextControl, {
            label: 'Product ID',
            value: attributes.productId,
            onChange: ( value ) => setAttributes( { productId: parseInt( value, 10 ) || 0 } ),
          } ),
          wp.element.createElement( ToggleControl, {
            label: 'Show Image',
            checked: attributes.showImage,
            onChange: () => setAttributes( { showImage: !attributes.showImage } ),
          } ),
          wp.element.createElement( ToggleControl, {
            label: 'Show Title',
            checked: attributes.showTitle,
            onChange: () => setAttributes( { showTitle: !attributes.showTitle } ),
          } ),
          wp.element.createElement( ToggleControl, {
            label: 'Show Price',
            checked: attributes.showPrice,
            onChange: () => setAttributes( { showPrice: !attributes.showPrice } ),
          } )
        ),
        wp.element.createElement( 'p', null, 'Product ID: ' + attributes.productId )
      );
    },
    save: function() {
      return null;
    },
  };

  wp.blocks.registerBlockType( 'the-super-ninety-four/product-card', block );
} )();
