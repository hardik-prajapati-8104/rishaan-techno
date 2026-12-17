<?php
	include_once ('include/projects-data.php');

	/* All projects are rendered once; filtering + pagination (8 per page) run in the browser
	   (assets/js/theme.js -> initProjectsFilter) so tabs and pages change without a page reload. */
	$per_page   = 8;
	$all        = projects_all();
	$categories = project_categories();
	foreach ($all as $i => $p) { $all[$i]['_n'] = $i; }

	$page_title = 'Our Projects | Rishaan Techno';
	include_once ('elements/header.php');
?>

    <!--======  Start Page Hero Section  ======-->
        <section class="page-hero bg_cover p-r z-1" data-src="assets/images/innerpage/bg/page-bg.jpg">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!--=== Page Content ===-->
                        <div class="page-content text-center">
                            <h1>Project</h1>
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li>Project</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <!--======  End Page Hero Section  ======-->
        <section class="axis-project_five pt-120 pb-120" id="project-list">
            <div class="container-fluid">
                <!--=== Intro + category filter ===-->
                <div class="row justify-content-center">
                    <div class="col-xl-8 col-lg-10">
                        <div class="section-title text-center mb-40" data-aos="fade-up" data-aos-duration="800">
                            <span class="sub-title">Our Work</span>
                            <h2 class="title">Real projects. Measurable results.</h2>
                            <p>Explore how we have helped businesses across industries modernise their technology, strengthen security and grow faster.</p>
                        </div>
                        <ul class="project-filter" id="projectFilter" aria-label="Filter projects by category">
                            <li><a href="projects.php" data-filter="" class="active">All <span>(<?php echo count($all); ?>)</span></a></li>
                            <?php foreach ($categories as $cat_name => $cat_total): ?>
                            <li><a href="<?php echo prj_e(projects_list_url(1, $cat_name)); ?>" data-filter="<?php echo prj_e($cat_name); ?>"><?php echo prj_e($cat_name); ?> <span>(<?php echo (int) $cat_total; ?>)</span></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="row justify-content-center project-grid" id="projectGrid" data-per-page="<?php echo (int) $per_page; ?>">
                    <?php foreach ($all as $k => $p): ?>
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12 project-item" data-category="<?php echo prj_e($p['category']); ?>">
                        <!-- Fexo Project item -->
                        <div class="axis-project-item style-one mb-30">
                            <div class="project-thumbnail">
                                <a href="<?php echo prj_e(project_url($p)); ?>"><?php echo project_img($p['image'], $p['title'], 'card', $p['_n']); ?></a>
                            </div>
                            <div class="project-content">
                                <a href="<?php echo prj_e(projects_list_url(1, $p['category'])); ?>" class="tag" data-filter-link="<?php echo prj_e($p['category']); ?>"><?php echo prj_e($p['category']); ?></a>
                                <h4 class="title"><a href="<?php echo prj_e(project_url($p)); ?>"><?php echo prj_e($p['title']); ?></a></h4>
                                <a href="<?php echo prj_e(project_url($p)); ?>" class="read-more style-one">View Details<i class="far fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="row">
                    <div class="col-lg-12">
                        <nav class="theme-pagination project-pagination text-center mt-30" id="projectsPagination" aria-label="Projects pagination"></nav>
                    </div>
                </div>
            </div>
        </section>

<?php
	include_once ('elements/footer.php')
?>
