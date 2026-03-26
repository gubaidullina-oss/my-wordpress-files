<?php
/*
 * The template for displaying all single posts
 */

get_header();
$sp_obj = new SpClass();

while (have_posts()) : the_post(); ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class('post container'); ?>>

		<nav class="breadcrumbs" aria-label="<?php esc_attr_e('Breadcrumbs', 'textdomain'); ?>">
			<?php if (function_exists('yoast_breadcrumb')) : ?>

				<?php yoast_breadcrumb('<ol class="breadcrumbs__list">', '</ol>'); ?>

			<?php elseif (function_exists('rank_math_the_breadcrumbs')) : ?>

				<?php rank_math_the_breadcrumbs(); ?>

			<?php else : ?>

				<ol class="breadcrumbs__list">
					<li class="breadcrumbs__item">
						<a class="breadcrumbs__link" href="<?php echo esc_url(home_url('/')); ?>">
							<?php esc_html_e('Home', 'textdomain'); ?>
						</a>
					</li>

					<?php
					$categories = get_the_category();
					if ($categories) :
						$category = $categories[0];
						$ancestors = get_ancestors($category->term_id, 'category');
						foreach (array_reverse($ancestors) as $ancestor_id) :
							$ancestor = get_category($ancestor_id);
							?>
							<li class="breadcrumbs__item">
								<a class="breadcrumbs__link" href="<?php echo esc_url(get_category_link($ancestor_id)); ?>">
									<?php echo esc_html($ancestor->name); ?>
								</a>
							</li>
						<?php endforeach; ?>
						<li class="breadcrumbs__item">
							<a class="breadcrumbs__link" href="<?php echo esc_url(get_category_link($category->term_id)); ?>">
								<?php echo esc_html($category->name); ?>
							</a>
						</li>
					<?php endif; ?>

					<li class="breadcrumbs__item breadcrumbs__item--current" aria-current="page">
						<?php the_title(); ?>
					</li>
				</ol>

			<?php endif; ?>
		</nav>

		<h1><?php $sp_obj->get_title(); ?></h1>

		<div class="entry-content">
			<?php the_content(); ?>
		</div>

	</article>

<?php
	if (comments_open() || get_comments_number()) :
		comments_template();
	endif;

endwhile;

get_sidebar();
get_footer();
