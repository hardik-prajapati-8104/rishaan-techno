<?php
include_once('include/blog-data.php');

/* ---------- Filters (category / tag / search) ---------- */
$all_posts = blog_sorted_posts($blog_posts);

$f_cat = isset($_GET['category']) ? trim((string) $_GET['category']) : '';
$f_tag = isset($_GET['tag']) ? trim((string) $_GET['tag']) : '';
$f_q   = isset($_GET['q']) ? trim((string) $_GET['q']) : '';

$posts = array_values(array_filter($all_posts, function ($p) use ($f_cat, $f_tag, $f_q) {
    if ($f_cat !== '' && strcasecmp($p['category'], $f_cat) !== 0) return false;
    if ($f_tag !== '' && !in_array(strtolower($f_tag), array_map('strtolower', $p['tags']), true)) return false;
    if ($f_q !== '') {
        $hay = strtolower($p['title'] . ' ' . $p['excerpt'] . ' ' . $p['category'] . ' ' . implode(' ', $p['tags']));
        if (strpos($hay, strtolower($f_q)) === false) return false;
    }
    return true;
}));

/* ---------- Pagination ---------- */
$total_posts = count($posts);
$total_pages = max(1, (int) ceil($total_posts / BLOG_PER_PAGE));
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $total_pages) $page = $total_pages;
$offset = ($page - 1) * BLOG_PER_PAGE;
$page_posts = array_slice($posts, $offset, BLOG_PER_PAGE);

$filters = ['category' => $f_cat, 'tag' => $f_tag, 'q' => $f_q];
$page_url = function ($n) use ($filters) {
    return blog_list_url($filters + ['page' => $n]);
};

$hero_title = 'Our Blog';
$active_filter = '';
if ($f_cat !== '') $active_filter = 'Category: ' . $f_cat;
elseif ($f_tag !== '') $active_filter = 'Tag: ' . $f_tag;
elseif ($f_q !== '') $active_filter = 'Search: ' . $f_q;

$page_title = 'Blog & Insights | Rishaan Techno';
include_once('elements/header.php');
?>
<!--======  Start Page Hero Section  ======-->
    <section class="page-hero bg_cover p-r z-1" data-src="assets/images/innerpage/bg/page-bg.jpg">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!--=== Page Content ===-->
                    <div class="page-content text-center">
                        <h1><?php echo blog_e($hero_title); ?></h1>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li>Our Blog</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!--======  End Page Hero Section  ======-->
    <section class="axis-blog-grid-sec pt-120 pb-90">
        <div class="container">
            <?php if ($active_filter !== ''): ?>
            <div class="blog-filter-bar mb-40">
                <span><?php echo blog_e($active_filter); ?> &nbsp;&middot;&nbsp; <?php echo (int) $total_posts; ?> result<?php echo $total_posts === 1 ? '' : 's'; ?></span>
                <a href="blog-grid.php">Clear filter <i class="far fa-times"></i></a>
            </div>
            <?php endif; ?>

            <div class="row">
                <?php if (empty($page_posts)): ?>
                <div class="col-12">
                    <div class="blog-empty text-center">
                        <h4>No articles found</h4>
                        <p>We could not find any posts matching your request. Please try another keyword or view all articles.</p>
                        <a href="blog-grid.php" class="theme-btn style-one">View All Articles<i class="far fa-arrow-right"></i></a>
                    </div>
                </div>
                <?php endif; ?>

                <?php foreach ($page_posts as $post): ?>
                <div class="col-xl-4 col-md-6 col-sm-6">
                    <div class="axis-blog-post-item style-one mb-30">
                        <div class="post-thumbnail">
                            <a href="<?php echo blog_e(blog_url($post)); ?>">
                                <img src="<?php echo blog_e(blog_thumb($post)); ?>" alt="<?php echo blog_e($post['title']); ?>" loading="lazy">
                            </a>
                        </div>
                        <div class="post-content">
                            <div class="post-meta">
                                <span><i class="far fa-tags"></i><?php echo blog_e($post['category']); ?></span>
                                <span><i class="far fa-calendar-alt"></i><?php echo blog_e(blog_date($post['date'])); ?></span>
                            </div>
                            <h4 class="title"><a href="<?php echo blog_e(blog_url($post)); ?>"><?php echo blog_e($post['title']); ?></a></h4>
                            <div class="post-bottom">
                                <a href="<?php echo blog_e(blog_url($post)); ?>" class="read-more style-one">Read Details<i class="far fa-arrow-right"></i></a>
                                <span><i class="far fa-comments"></i>(<?php echo sprintf('%02d', $post['comments']); ?>) Comments</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if ($total_pages > 1): ?>
            <div class="row">
                <div class="col-lg-12">
                    <nav class="theme-pagination text-center mt-30" aria-label="Blog pagination">
                        <ul>
                            <?php if ($page > 1): ?>
                            <li><a href="<?php echo blog_e($page_url($page - 1)); ?>" aria-label="Previous page" rel="prev"><i class="fas fa-arrow-left"></i></a></li>
                            <?php else: ?>
                            <li class="disabled"><span aria-hidden="true"><i class="fas fa-arrow-left"></i></span></li>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="<?php echo $i === $page ? 'active' : ''; ?>">
                                <a href="<?php echo blog_e($page_url($i)); ?>"<?php echo $i === $page ? ' aria-current="page"' : ''; ?>><?php echo sprintf('%02d', $i); ?></a>
                            </li>
                            <?php endfor; ?>

                            <?php if ($page < $total_pages): ?>
                            <li><a href="<?php echo blog_e($page_url($page + 1)); ?>" aria-label="Next page" rel="next"><i class="fas fa-arrow-right"></i></a></li>
                            <?php else: ?>
                            <li class="disabled"><span aria-hidden="true"><i class="fas fa-arrow-right"></i></span></li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

<?php
	include_once ('elements/footer.php')
?>
