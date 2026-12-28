<?php
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'snf-content' ); ?> style="background:#FFFFFF;color:#0F172A;padding:1.5rem;">
    <h2 style="color:#0F172A;"><a href="<?php the_permalink(); ?>" style="color:#D4AF37;"><?php the_title(); ?></a></h2>
    <div style="color:#0F172A;"><?php the_excerpt(); ?></div>
</article>