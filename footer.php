<footer class="site-footer">
  <div class="container footer-widgets">

    <?php for ( $i = 1; $i <= 4; $i++ ) : ?>
      <div class="footer-column">
        <?php if ( is_active_sidebar( "footer-$i" ) ) : ?>
          <?php dynamic_sidebar( "footer-$i" ); ?>
        <?php endif; ?>
      </div>
    <?php endfor; ?>

  </div>
</footer>
<a href="https://wa.me/5218135550071?text=Hola,%20me%20gustar%C3%ADa%20pedir%20m%C3%A1s%20informaci%C3%B3n."
   class="whatsapp-float btn-whatsapp-float"
   target="_blank"
   rel="nofollow noopener">
   <img src="https://cgrya.com/wp-content/uploads/2025/06/whatsapp-1-1.png" alt="WhatsApp" width="60" height="60">
</a>
<?php wp_footer(); ?>
</body>
</html>
