/**
 * Product Card block save (PHP-rendered, so returns null).
 */

( function() {
  const { registerBlockType } = wp.blocks;

  wp.blocks.registerBlockType( 'the-super-ninety-four/product-card', {
    save: function() {
      return null;
    },
  } );
} )();
