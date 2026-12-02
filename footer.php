</main><!-- #main-wrapper -->

        <aside id="sidebar-wrapper">
            <div id="sidebartop" class="sidebar">
                <h3 class="sidebar-title">Profile</h3>
                <div class="widget-content">
                    <a href="/about">
                        <?php
                        if ( function_exists( 'get_simple_local_avatar' ) ) {
                            echo get_simple_local_avatar( 'shirui816@gmail.com', 80, '', 'my photo', array( 'class' => 'profile-img' ) );
                        } else {
                            echo get_avatar( 'shirui816@gmail.com', 80, '', 'my photo', array( 'class' => 'profile-img' ) );
                        }
                        ?>
                    </a>
                    <dl class="profile-datablock">
                        <dt class="profile-data">
                            <a class="profile-name-link" href="https://v2ex.com/member/necomancer" rel="author" style="background-image: url(https://v2ex.com/static/icon-192.png); background-size: 16px 16px;">Nox</a>
                        </dt>
                    </dl>
                    <a class="profile-link" href="/about" rel="author">View my complete profile</a>
                    <div class="clear"></div>
                </div>
                <?php if ( is_active_sidebar( 'sidebartop' ) ) : ?>
                    <?php dynamic_sidebar( 'sidebartop' ); ?>
                <?php endif; ?>
            </div>

            <?php get_sidebar( 'bot' ); ?>
        </aside><!-- #sidebar-wrapper -->
    </div><!-- #content-wrapper -->

    <footer id="footer-wrapper">
        <div id="footer">
            <p>This Blog is Powered by <a href="https://wordpress.org/">WordPress</a>. Blogger Rounders Theme remade by <a href="https://www.shirui.me">Nox</a></p>
        </div>
    </footer>
</div><!-- #outer-wrapper -->

<a href="#" id="back2Top" title="Back to top" aria-label="Back to top">
    <span>Back2Top</span>
    <svg viewBox="0 0 12 12" width="10" height="10" aria-hidden="true"><path d="M2 8l4-4 4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
</a>

<script>
(function() {
    var btn = document.getElementById('back2Top');
    if (!btn) return;

    var toggleBtn = function() {
        if (window.scrollY > 100) {
            btn.classList.add('show');
        } else {
            btn.classList.remove('show');
        }
    };

    window.addEventListener('scroll', toggleBtn, { passive: true });
    toggleBtn();

    btn.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
