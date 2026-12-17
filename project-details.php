<?php
	include_once ('include/projects-data.php');
	$all_projects = projects_all();
	$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
	$project = $slug !== '' ? project_find($slug) : ($all_projects[0] ?? null);
	if ($project === null) {
		header('Location: projects.php');
		exit;
	}
	$idx = 0;
	foreach ($all_projects as $i => $p) { if ($p['slug'] === $project['slug']) { $idx = $i; break; } }
	$prev = $idx > 0 ? $all_projects[$idx - 1] : $all_projects[count($all_projects) - 1];
	$next = $idx < count($all_projects) - 1 ? $all_projects[$idx + 1] : $all_projects[0];

	/* Related: same category first, then fill with other projects */
	$related = [];
	foreach ($all_projects as $i => $p) {
		if ($p['slug'] !== $project['slug'] && $p['category'] === $project['category']) { $p['_n'] = $i; $related[] = $p; }
	}
	foreach ($all_projects as $i => $p) {
		if (count($related) >= 4) { break; }
		if ($p['slug'] !== $project['slug'] && $p['category'] !== $project['category']) { $p['_n'] = $i; $related[] = $p; }
	}
	$related = array_slice($related, 0, 4);
	$feature_cols = array_chunk($project['features'], 2);

	$page_title = $project['title'] . ' | Rishaan Techno';
	include_once ('elements/header.php');
?>
    <!--======  Start Page Hero Section  ======-->
        <section class="page-hero bg_cover p-r z-1" data-src="assets/images/innerpage/bg/page-bg.jpg">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <!--=== Page Content ===-->
                        <div class="page-content text-center">
                            <h1><?php echo prj_e($project['title']); ?></h1>
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><a href="projects.php">Project</a></li>
                                <li>Project Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <!--======  End Page Hero Section  ======-->

    <!--======  Start Project Details Section  ======-->
        <section class="axis-project-details-sec pt-120 pb-120">
            <div class="container">
                <!--=== Project Details Wrapper ===-->
                <div class="project-details-wrapper">
                    <div class="project-main">
                        <!--=== Project Thumbnail ===-->
                        <div class="project-thumbnail project-hero-img mb-50" data-aos="fade-up" data-aos-duration="1000">
                            <?php echo project_img($project['hero'], $project['title'], 'hero', $idx); ?>
                        </div>
                        <!--=== Project Content ===-->
                        <div class="project-content">
                            <div class="row">
                                <div class="col-xl-8 order-2 order-xl-1" data-aos="fade-up" data-aos-duration="1000">
                                    <h3 class="title"><?php echo prj_e($project['tagline']); ?></h3>
                                    <?php foreach ($project['overview'] as $para): ?>
                                    <p><?php echo prj_e($para); ?></p>
                                    <?php endforeach; ?>

                                    <div class="project-stats">
                                        <?php foreach ($project['stats'] as $stat): ?>
                                        <div class="stat">
                                            <strong><?php echo prj_e($stat['value']); ?></strong>
                                            <span><?php echo prj_e($stat['label']); ?></span>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <h3>The Challenge</h3>
                                    <p><?php echo prj_e($project['challenge']); ?></p>
                                    <h3>Our Solution</h3>
                                    <p><?php echo prj_e($project['solution']); ?></p>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <!--=== Fexo Image ===-->
                                            <div class="axis-image mb-30" data-aos="fade-up" data-aos-duration="1200">
                                                <?php echo project_img($project['gallery'][0], $project['title'] . ' - image 1', 'gallery', 0); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <!--=== Fexo Image ===-->
                                            <div class="axis-image mb-30" data-aos="fade-up" data-aos-duration="1400">
                                                <?php echo project_img($project['gallery'][1], $project['title'] . ' - image 2', 'gallery', 1); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 order-1 order-xl-2">
                                    <div class="project-info-box mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="1200">
                                        <h3>Project Information</h3>
                                        <ul>
                                            <li>Client:<span><?php echo prj_e($project['client']); ?></span></li>
                                            <li>Category:<span><?php echo prj_e($project['category']); ?></span></li>
                                            <li>Location:<span><?php echo prj_e($project['location']); ?></span></li>
                                            <li>Completed:<span><?php echo prj_e($project['completed']); ?></span></li>
                                            <li>Duration:<span><?php echo prj_e($project['duration']); ?></span></li>
                                        </ul>
                                        <a href="contact.php" class="theme-btn style-one project-info-btn" style="    margin-top: 40px;
    display: flex;">Start a Similar Project<i class="far fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>

                            <h3 data-aos="fade-up" data-aos-duration="1400">What We Delivered</h3>
                            <div class="row" data-aos="fade-up" data-aos-duration="1600">
                                <?php foreach ($feature_cols as $col): ?>
                                <div class="col-xl-4 col-md-6">
                                    <ul class="check-list style-one mb-30">
                                        <?php foreach ($col as $item): ?>
                                        <li><i class="far fa-check"></i><?php echo prj_e($item); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <h3 data-aos="fade-up" data-aos-duration="1800">The Results of Our Project</h3>
                            <div class="row">
                                <?php foreach ($project['results'] as $r => $result): ?>
                                <div class="col-lg-4">
                                    <!--=== Fexo Content Item ===-->
                                    <div class="axis-content-item mb-50" data-aos="fade-up" data-aos-duration="<?php echo 2000 + $r * 100; ?>">
                                        <div class="content">
                                            <h4><span class="icon"><img src="assets/images/innerpage/icon/check.png" alt="check icon"></span> <?php echo prj_e($result['title']); ?></h4>
                                            <p><?php echo prj_e($result['text']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="row align-items-center">
                                <div class="col-xl-6">
                                    <div class="content-box mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="2400">
                                        <h4 class="tech-title">Technologies Used</h4>
                                        <ul class="tech-tags">
                                            <?php foreach ($project['technologies'] as $tech): ?>
                                            <li><?php echo prj_e($tech); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <div class="axis-image" data-aos="fade-up" data-aos-duration="2500">
                                        <?php echo project_img($project['gallery'][2], $project['title'] . ' - image 3', 'gallery', 2); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--=== Post Navigation Wrapper ===-->
                <div class="post-navigation-wrapper mt-60" data-aos="fade-up" data-aos-duration="2600">
                    <div class="post-navigation-item prev-item">
                        <div class="thumbnail">
                            <?php echo project_img($prev['image'], $prev['title'], 'card', 0); ?>
                        </div>
                        <div class="content">
                            <h4><a href="<?php echo prj_e(project_url($prev)); ?>">Prev</a></h4>
                            <p><?php echo prj_e($prev['title']); ?></p>
                        </div>
                    </div>
                    <div class="post-navigation-item next-item item-rtl">
                        <div class="thumbnail">
                            <?php echo project_img($next['image'], $next['title'], 'card', 1); ?>
                        </div>
                        <div class="content">
                            <h4><a href="<?php echo prj_e(project_url($next)); ?>">Next</a></h4>
                            <p><?php echo prj_e($next['title']); ?></p>
                        </div>
                    </div>
                </div>

                <!--=== Related Projects ===-->
                <div class="related-projects mt-100">
                    <h3 class="related-title mb-40" data-aos="fade-up" data-aos-duration="800">Related Projects</h3>
                    <div class="row axis-project_five">
                        <?php foreach ($related as $k => $p): ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                            <div class="axis-project-item style-one mb-30" data-aos="fade-up" data-aos-duration="<?php echo 800 + $k * 200; ?>">
                                <div class="project-thumbnail">
                                    <a href="<?php echo prj_e(project_url($p)); ?>"><?php echo project_img($p['image'], $p['title'], 'card', $p['_n']); ?></a>
                                </div>
                                <div class="project-content">
                                    <a href="<?php echo prj_e(projects_list_url(1, $p['category'])); ?>#project-list" class="tag"><?php echo prj_e($p['category']); ?></a>
                                    <h4 class="title"><a href="<?php echo prj_e(project_url($p)); ?>"><?php echo prj_e($p['title']); ?></a></h4>
                                    <a href="<?php echo prj_e(project_url($p)); ?>" class="read-more style-one">View Details<i class="far fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>
    <!--======  End Project Details Section  ======-->

<?php
	include_once ('elements/footer.php')
?>
