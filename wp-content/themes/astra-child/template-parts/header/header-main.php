<header class="site-header">
    <div class="header-container">
        <div class="site-logo">
            <?php astra_child_site_logo(); ?>
        </div>
        
        <div class="header-navigation-wrap">
            <div class="header-search">
                <form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <input type="search" class="search-field" placeholder="Search" name="s" />
                    <button type="submit" class="search-submit">
                        <img class="search_image" src="<?php echo site_url().'/wp-content/uploads/2026/01/pngtree-vector-search-icon-png-image_320926-2.jpg'; ?>" alt="Search">
                    </button>
                </form>
            </div>

            <nav class="site-nav">
                <ul class="nav-list">
                    <li class="menu-item-cta">
                        <a href="/consultancy" class="btn-get">GET</a>
                    </li>
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'primary',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'fallback_cb'    => false,
                    ) );
                    ?>
                </ul>
            </nav>
        </div>
    </div>
</header>