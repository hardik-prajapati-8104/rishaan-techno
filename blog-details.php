<?php
include_once('include/blog-data.php');

$all_posts = blog_sorted_posts($blog_posts);
$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
$post = $slug !== '' ? blog_find_by_slug($all_posts, $slug) : $all_posts[0];

if ($post === null) {
    http_response_code(404);
    header('Location: blog-grid.php');
    exit;
}

/* Previous / next / recent */
$idx = 0;
foreach ($all_posts as $i => $p) {
    if ($p['id'] === $post['id']) { $idx = $i; break; }
}
$newer = $idx > 0 ? $all_posts[$idx - 1] : null;
$older = $idx < count($all_posts) - 1 ? $all_posts[$idx + 1] : null;
$recent = array_slice(array_values(array_filter($all_posts, function ($p) use ($post) {
    return $p['id'] !== $post['id'];
})), 0, 3);
$categories = blog_categories($all_posts);
$tags = blog_all_tags($all_posts);

/* Sample comments (the first N are shown, N = comment count of the post) */
$sample_comments = [
    ['Mariya Dsuza', 'comment1.jpg', '16 Jun, 2025 06:30 pm', 'A very clear and practical article. The step-by-step approach makes it easy to share with our management team.'],
    ['Michel Phelps', 'comment2.jpg', '16 Jun, 2025 08:30 pm', 'Great insights. We started a similar initiative last quarter and the results have been encouraging so far.'],
    ['Rahul Mehta', 'comment1.jpg', '17 Jun, 2025 10:15 am', 'Thanks for putting this together. Would love to see a follow-up covering implementation costs and timelines.'],
    ['Sophia Turner', 'comment2.jpg', '17 Jun, 2025 02:40 pm', 'Well written and easy to follow. The points on planning and measurement are particularly useful.'],
    ['Daniel Brooks', 'comment1.jpg', '18 Jun, 2025 09:05 am', 'We reached out to the team for a consultation after reading this. Professional and responsive from day one.'],
    ['Aisha Khan', 'comment2.jpg', '18 Jun, 2025 11:50 am', 'Excellent summary. Sharing this with my colleagues who are evaluating similar solutions.'],
    ['Thomas Weber', 'comment1.jpg', '19 Jun, 2025 04:20 pm', 'Balanced, realistic and actionable advice. This is the kind of content more IT providers should publish.'],
];
$comments = array_slice($sample_comments, 0, $post['comments']);

$page_title = $post['title'] . ' | Rishaan Techno Blog';
include_once('elements/header.php');
?>

<!--======  Start Page Hero Section  ======-->
<section class="page-hero bg_cover p-r z-1" data-src="assets/images/innerpage/bg/page-bg.jpg">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!--=== Page Content ===-->
                <div class="page-content text-center">
                    <h1>Blog Details</h1>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="blog-grid.php">Our Blog</a></li>
                        <li>Blog Details</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!--======  End Page Hero Section  ======-->

<!--======  Start Blog Details Section  ======-->
    <section class="axis-blog-details-sec pt-120 pb-70">
        <div class="container">
            <div class="row">
                <div class="col-xl-8">
                    <!--=== Blog Details wrapper ===-->
                    <div class="blog-details-wrapper">
                        <!--=== Blog Post Main ===-->
                        <div class="blog-post-main mb-70" data-aos="fade-up" data-aos-duration="1000">
                            <div class="blog-post-item">
                                <div class="post-thumbnail">
                                    <img src="<?php echo blog_e(blog_hero($post)); ?>" alt="<?php echo blog_e($post['title']); ?>">
                                </div>
                                <div class="post-content">
                                    <div class="post-meta">
                                        <span><i class="far fa-user"></i> By <a href="#"><?php echo blog_e($post['author']); ?></a></span>
                                        <span><i class="far fa-calendar-alt"></i><?php echo blog_e(blog_date($post['date'])); ?></span>
                                        <span><i class="far fa-tags"></i><a href="<?php echo blog_e(blog_list_url(['category' => $post['category']])); ?>"><?php echo blog_e($post['category']); ?></a></span>
                                        <span><i class="far fa-comment"></i><a href="#comments">Comments (<?php echo sprintf('%02d', $post['comments']); ?>)</a></span>
                                    </div>
                                    <h4 class="title"><?php echo blog_e($post['title']); ?></h4>

                                    <?php foreach ($post['content'] as $block): ?>
                                        <?php if ($block[0] === 'p'): ?>
                                            <p><?php echo blog_e($block[1]); ?></p>
                                        <?php elseif ($block[0] === 'h'): ?>
                                            <h5><?php echo blog_e($block[1]); ?></h5>
                                        <?php elseif ($block[0] === 'list'): ?>
                                            <ul class="blog-list">
                                                <?php foreach ($block[1] as $li): ?>
                                                <li><?php echo blog_e($li); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php elseif ($block[0] === 'quote'): ?>
                                            <blockquote>
                                                <div class="content">
                                                    <p><?php echo blog_e($block[1]); ?></p>
                                                    <h5><?php echo blog_e($block[2]); ?></h5>
                                                </div>
                                            </blockquote>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="entry-footer mt-30">
                                <div class="tag-links">
                                    <span>Tag:</span>
                                    <?php foreach ($post['tags'] as $t): ?>
                                    <a href="<?php echo blog_e(blog_list_url(['tag' => $t])); ?>"><?php echo blog_e($t); ?></a>
                                    <?php endforeach; ?>
                                </div>
                                <div class="social-share">
                                    <span>Share:</span>
                                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>

                        <!--=== Previous / Next ===-->
                        <div class="blog-post-nav mb-80" data-aos="fade-up" data-aos-duration="1000">
                            <?php if ($newer): ?>
                            <a href="<?php echo blog_e(blog_url($newer)); ?>" class="prev"><small><i class="far fa-arrow-left"></i> Newer Post</small><?php echo blog_e($newer['title']); ?></a>
                            <?php endif; ?>
                            <?php if ($older): ?>
                            <a href="<?php echo blog_e(blog_url($older)); ?>" class="next"><small>Older Post <i class="far fa-arrow-right"></i></small><?php echo blog_e($older['title']); ?></a>
                            <?php endif; ?>
                        </div>

                        <!--=== Comments ===-->
                        <?php if (!empty($comments)): ?>
                        <div class="comments-area mb-80" id="comments" data-aos="fade-up" data-aos-duration="1200">
                            <h3 class="comments-title">Popular Comments (<?php echo sprintf('%02d', count($comments)); ?>)</h3>
                            <ul class="comments-list">
                                <?php foreach ($comments as $c): ?>
                                <li>
                                    <div class="comment">
                                        <div class="comment-avatar">
                                            <img src="assets/images/innerpage/blog/<?php echo blog_e($c[1]); ?>" alt="<?php echo blog_e($c[0]); ?>">
                                        </div>
                                        <div class="comment-wrap">
                                            <div class="comment-author-content">
                                                <span class="author-name"><?php echo blog_e($c[0]); ?><span class="date"><?php echo blog_e($c[2]); ?></span></span>
                                                <p><?php echo blog_e($c[3]); ?></p>
                                                <a href="#reply-form" class="reply"><i class="fas fa-reply"></i>Reply</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <!--=== Contact Wrapper ===-->
                        <div class="comment-wrapper mb-50" id="reply-form" data-aos="fade-up" data-aos-duration="1400">
                            <h3 class="mb-30">Leave a Reply</h3>
                            <form autocomplete="off" class="comment-form" action="#" method="post" onsubmit="return false;">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input type="text" class="form_control" placeholder="Name" name="name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <input type="email" class="form_control" placeholder="Email" name="email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <textarea class="form_control" placeholder="Message" name="message" rows="5" cols="8"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <button class="theme-btn style-one" type="submit">Submit Comment</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <!--===  Sidebar Widget Area  ===-->
                    <div class="sidebar-widget-area">
                        <!--===  Search  ===-->
                        <div class="sidebar-widget sidebar-search-widget mb-30" data-aos="fade-up" data-aos-duration="600">
                            <div class="widget-content">
                                <form action="blog-grid.php" method="get">
                                    <div class="form-group">
                                        <input type="search" class="form_control" placeholder="Enter Keyword" name="q" required>
                                        <button class="search-btn" type="submit" aria-label="Search"><i class="far fa-search"></i></button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!--===  Category  ===-->
                        <div class="sidebar-widget sidebar-nav-widget mb-30" data-aos="fade-up" data-aos-duration="800">
                            <h4 class="widget-title">Category</h4>
                            <div class="widget-content">
                                <ul>
                                    <?php foreach ($categories as $name => $count): ?>
                                    <li><a href="<?php echo blog_e(blog_list_url(['category' => $name])); ?>"><?php echo blog_e($name); ?> (<?php echo (int) $count; ?>)<span><i class="far fa-arrow-right"></i></span></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <!--=== Recent Posts ===-->
                        <div class="sidebar-widget sidebar-post-widget mb-40" data-aos="fade-up" data-aos-duration="1000">
                            <h4 class="widget-title">Recent Posts</h4>
                            <div class="widget-content">
                                <ul class="recent-post-list">
                                    <?php foreach ($recent as $r): ?>
                                    <li class="post-thumbnail-content mb-4">
                                        <img src="<?php echo blog_e(blog_thumb($r)); ?>" alt="<?php echo blog_e($r['title']); ?>" style="width:100px;height:100px;object-fit:cover;">
                                        <div class="post-title-date">
                                            <span class="posted-on"><a href="<?php echo blog_e(blog_url($r)); ?>"><?php echo blog_e(blog_date($r['date'])); ?></a></span>
                                            <h5><a href="<?php echo blog_e(blog_url($r)); ?>"><?php echo blog_e($r['title']); ?></a></h5>
                                        </div>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                        <!--=== Tags ===-->
                        <div class="sidebar-widget sidebar-tag-widget mb-30" data-aos="fade-up" data-aos-duration="1200">
                            <h4 class="widget-title">Popular Tags</h4>
                            <div class="widget-content">
                                <?php foreach (array_slice($tags, 0, 12) as $t): ?>
                                <a href="<?php echo blog_e(blog_list_url(['tag' => $t])); ?>"><?php echo blog_e($t); ?></a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<!--======  End Blog Details Section  ======-->

<?php
	include_once ('elements/footer.php')
?>
