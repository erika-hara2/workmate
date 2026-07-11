<section class="top-news contents-section">
	<div class="container">
		<div class="top-news__head">
			<h2 class="heading">お知らせ</h2>
		</div>
		<div class="top-news__body">
			<ul class="top-news__list">
				<li>
					<div class="top-news__lead">
						<h3>新着情報</h3>
						<a class="text-green-link top-news__textlink" href="<?php echo esc_url(home_url('/news/')); ?>"><span>一覧を見る</span></a>
					</div>
					<div class="top-news__detail">
						<?php
						$loop = new WP_Query(array(
							'post_type'   => 'news',
							'posts_per_page' => '1',
							'order' => 'DESC',
							'taxonomy' => 'news_category',
							'tax_query' => array(
								array(
									'taxonomy' => 'news', //タクソノミーnews
									'field' => 'slug',
									'taxonomy' => 'news_category',
									'terms' => 'product', //ターム名
									'operator' => 'NOT IN',
								),
							),

						));
						while ($loop->have_posts()) : $loop->the_post();
						?>
							<a href="<?php the_permalink(); ?>" id="news-post-<?php the_ID(); ?>">
								<h3>
									<?php if (mb_strlen($post->post_title) > 60) : ?>
										<?php echo mb_substr(strip_tags($post->post_title), 0, 60) . '…'; ?>
									<?php else : ?>
										<?php echo $post->post_title; ?>
									<?php endif; ?>
								</h3>
								<span class="top-news__date"><?php echo date('Y.m.d', strtotime($post->post_date)); ?></span>
							</a>
						<?php endwhile; ?>
					</div>
				</li>
				<li>
					<div class="top-news__lead">
						<h3>メディア掲載</h3>
						<a class="text-green-link top-news__textlink" href="<?php echo esc_url(home_url('/news_category/media/')); ?>"><span>一覧を見る</span></a>
					</div>
					<div class="top-news__detail">
						<?php
						$loop = new WP_Query(array(
							'post_type'     => 'news',
							'posts_per_page' => '1',
							'order' => 'DESC',
							'taxonomy' => 'news_category',
							'term' => 'media',
						));
						while ($loop->have_posts()) : $loop->the_post();
						?>
							<a href="<?php the_permalink(); ?>" id="news-post-<?php the_ID(); ?>">
								<h3>
									<?php if (mb_strlen($post->post_title) > 60) : ?>
										<?php echo mb_substr(strip_tags($post->post_title), 0, 60) . '…'; ?>
									<?php else : ?>
										<?php echo $post->post_title; ?>
									<?php endif; ?>
								</h3>
								<span class="top-news__date"><?php echo date('Y.m.d', strtotime($post->post_date)); ?></span>
							</a>
						<?php endwhile; ?>
					</div>
				</li>
				<li>
					<div class="top-news__lead">
						<h3>機能アップデート</h3>
						<a class="text-green-link top-news__textlink" href="<?php echo esc_url(home_url('/news_category/product/')); ?>"><span>一覧を見る</span></a>
					</div>
					<div class=" top-news__detail">
						<?php
						$loop = new WP_Query(array(
							'post_type'   => 'news',
							'posts_per_page' => '1',
							'order' => 'DESC',
							'taxonomy' => 'news_category',
							'tax_query' => array(
								array(
									'field' => 'slug',
									'taxonomy' => 'news_category',
									'terms' => 'product',
								),
							),
						));
						while ($loop->have_posts()) : $loop->the_post();
						?>
							<a href="<?php the_permalink(); ?>" id="news-post-<?php the_ID(); ?>">
								<h3>
									<?php if (mb_strlen($post->post_title) > 60) : ?>
										<?php echo mb_substr(strip_tags($post->post_title), 0, 60) . '…'; ?>
									<?php else : ?>
										<?php echo $post->post_title; ?>
									<?php endif; ?>
								</h3>
								<span class="top-news__date"><?php echo date('Y.m.d', strtotime($post->post_date)); ?></span>
							</a>
						<?php endwhile; ?>
					</div>
				</li>
			</ul>
			<?php wp_reset_postdata(); ?>
			
		</div>
	</div>
</section>