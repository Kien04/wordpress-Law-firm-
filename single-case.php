<?php
/**
 * The template for displaying all single events
 */
get_header(); 
$show_title = lawgne_get_theme_opt('show_case_title','1');
?>
    <div class="container kng-content-container">
    <div class="row kng-content-row">
        <div id="kng-content-area" class="<?php lawgne_content_css_class(['content_col'=> 'single_case_content_col','sidebar_pos' => 'single_case_sidebar_pos']); ?>">
            <div class="kng-single-case-wrap">
            <?php
                while ( have_posts() )
                {
                    the_post();
                    if (has_post_thumbnail()){
                        the_post_thumbnail('large');
                    }
                    if( $show_title == '1' )
                        lawgne_post_title(['tag' => 'h3']); 
                    ?>  
                    <div class="kng-post-content clearfix"> 
                       <?php the_content(); ?> 
                    </div>
                    <?php 
                    if ( comments_open() || get_comments_number() ){
                        comments_template();
                    }
                }

            ?>
            </div>
        </div>
        <?php lawgne_sidebar(['content_col'=> 'single_case_content_col','sidebar_pos' => 'single_case_sidebar_pos','class' => 'case-sidebar']); ?>
    </div>
</div>
<?php
get_footer(); ?>

