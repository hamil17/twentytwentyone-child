<?php
?>
<div class="custom-breadcrumbs">
    <ul class="custom-breadcrumbs__container">
        <li class="custom-breadcrumbs__item">
            <a href="/">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id=" home 02" clip-path="url(#clip0_705_4556)">
                        <path id="Vector" d="M6.66694 11.5001C6.53434 11.5001 6.40716 11.5528 6.31339 11.6465C6.21962 11.7403 6.16694 11.8675 6.16694 12.0001C6.16694 12.1327 6.21962 12.2599 6.31339 12.3536C6.40716 12.4474 6.53434 12.5001 6.66694 12.5001V11.5001ZM9.33361 12.5001C9.46622 12.5001 9.5934 12.4474 9.68716 12.3536C9.78093 12.2599 9.83361 12.1327 9.83361 12.0001C9.83361 11.8675 9.78093 11.7403 9.68716 11.6465C9.5934 11.5528 9.46622 11.5001 9.33361 11.5001V12.5001ZM10.7869 14.1668H5.21361V15.1668H10.7876L10.7869 14.1668ZM2.38694 5.20876L6.64628 2.25275L6.07628 1.43342L1.81694 4.38742L2.38694 5.20876ZM9.35428 2.25275L13.6136 5.20876L14.1836 4.38742L9.92494 1.43342L9.35428 2.25275ZM13.0743 8.75542V12.0074H14.0743V8.75542H13.0743ZM2.92628 12.0074V8.75542H1.92628V12.0074H2.92628ZM2.92628 8.75542C2.92538 8.4519 2.86281 8.15174 2.74236 7.87314C2.62192 7.59454 2.44611 7.34333 2.22561 7.13475L1.53494 7.85809C1.65766 7.97327 1.75563 8.11223 1.82291 8.2665C1.89019 8.42077 1.92536 8.58712 1.92628 8.75542H2.92628ZM13.7756 7.13475C13.555 7.34327 13.3791 7.59446 13.2585 7.87306C13.1379 8.15166 13.0753 8.45186 13.0743 8.75542H14.0743C14.0752 8.58712 14.1104 8.42077 14.1776 8.2665C14.2449 8.11223 14.3429 7.97327 14.4656 7.85809L13.7756 7.13475ZM6.64628 2.25275C7.04496 1.97956 7.51697 1.83335 8.00028 1.83335C8.48359 1.83335 8.95559 1.97956 9.35428 2.25275L9.92494 1.43342C9.35879 1.04396 8.68779 0.835449 8.00061 0.835449C7.31343 0.835449 6.64243 1.04396 6.07628 1.43342L6.64628 2.25275ZM5.21361 14.1668C4.62419 14.1831 4.05237 13.9649 3.62366 13.56C3.19495 13.1552 2.94438 12.5968 2.92694 12.0074H1.92628C1.94361 12.8621 2.30018 13.6749 2.91645 14.2673C3.53272 14.8597 4.35895 15.1832 5.21361 15.1668V14.1668ZM10.7876 15.1668C11.6423 15.1832 12.4685 14.8597 13.0848 14.2673C13.701 13.6749 14.0569 12.8621 14.0743 12.0074H13.0743C13.0568 12.5968 12.8063 13.1552 12.3776 13.56C11.9489 13.9649 11.3764 14.1831 10.7869 14.1668L10.7876 15.1668ZM13.6136 5.20876C13.769 5.31112 13.8992 5.44744 13.9943 5.60744C14.0894 5.76744 14.1469 5.94694 14.1625 6.1324C14.1781 6.31786 14.1514 6.50445 14.0843 6.67808C14.0173 6.85171 13.9118 7.00786 13.7756 7.13475L14.4656 7.85809C14.7091 7.62877 14.8986 7.3476 15.0186 7.03541C15.1387 6.72322 15.187 6.38801 15.1599 6.05462C15.1328 5.72123 15.0311 5.39821 14.8622 5.10949C14.6933 4.82077 14.4616 4.57376 14.1843 4.38675L13.6136 5.20876ZM1.81694 4.38742C1.53962 4.57443 1.30792 4.82144 1.13903 5.11016C0.970145 5.39887 0.868388 5.7219 0.841305 6.05528C0.814221 6.38867 0.862505 6.72388 0.982579 7.03608C1.10265 7.34827 1.29144 7.62944 1.53494 7.85875L2.22561 7.13475C2.08943 7.00791 1.98382 6.8518 1.91675 6.67819C1.84968 6.50459 1.82291 6.31803 1.83844 6.13257C1.85398 5.94711 1.91142 5.7676 2.00643 5.60757C2.10145 5.44754 2.23155 5.31118 2.38694 5.20876L1.81694 4.38742ZM6.66694 12.5001H9.33361V11.5001H6.66694V12.5001Z" fill="white"/>
                    </g>
                    <defs>
                        <clipPath id="clip0_705_4556">
                            <rect width="16" height="16" fill="white"/>
                        </clipPath>
                    </defs>
                </svg>
            </a>
        </li>

        <?php if (is_page()) : ?>
            <?php
            $parent_id = wp_get_post_parent_id(get_the_ID());
            if ($parent_id) :
                $parent_title = get_the_title($parent_id);
                $parent_link = get_permalink($parent_id);
            ?>
                <li class="custom-breadcrumbs__item">
                    <a href="<?php echo $parent_link; ?>"><?php echo $parent_title; ?></a>
                </li>
            <?php endif; ?>
            <li class="custom-breadcrumbs__item"><?php echo get_the_title(); ?></li>

        <?php elseif (is_category()) : ?>
            <?php
            $current_category = get_queried_object();
            if ($current_category->term_id == 104) :
            ?>
                <li class="custom-breadcrumbs__item"><?php _e("Actualidad", "ONECEU"); ?></li>
            <?php else : ?>
                <li class="custom-breadcrumbs__item">
                    <a href="<?php echo get_category_link(104); ?>"><?php _e("Actualidad", "ONECEU"); ?></a>
                </li>
                <li class="custom-breadcrumbs__item"><?php echo $current_category->name; ?></li>
            <?php endif; ?>

        <?php elseif (is_singular('publicacion')) : ?>
            <li class="custom-breadcrumbs__item">
                <a href="/investigacion/libros/"><?php _e("Libros publicados", "ONECEU"); ?></a>
            </li>
            <li class="custom-breadcrumbs__item"><?php echo get_the_title(); ?></li>

        <?php elseif (is_single()) : ?>
            <li class="custom-breadcrumbs__item">
                <a href="<?php echo get_category_link(104); ?>"><?php _e("Actualidad", "ONECEU"); ?></a>
            </li>
            <li class="custom-breadcrumbs__item"><?php echo get_the_title(); ?></li>

        <?php elseif (is_search()) : ?>
            <li class="custom-breadcrumbs__item"><?php _e("Resultados de búsqueda", "ONECEU"); ?></li>
            
        <?php else : ?>
            <li class="custom-breadcrumbs__item"><?php echo get_the_title(); ?></li>
        <?php endif; ?>
    </ul>
</div>