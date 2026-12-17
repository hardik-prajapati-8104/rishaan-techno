<?php
	include_once ('include/services-data.php');
	$all_services = services_all();
	$slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
	$service = $slug !== '' ? service_find($slug) : ($all_services[0] ?? null);
	if ($service === null) {
		header('Location: services.php');
		exit;
	}
	$idx = 0;
	foreach ($all_services as $i => $s) { if ($s['slug'] === $service['slug']) { $idx = $i; break; } }
	$prev = $idx > 0 ? $all_services[$idx - 1] : null;
	$next = $idx < count($all_services) - 1 ? $all_services[$idx + 1] : null;
	$others = [];
	foreach ($all_services as $s) { if ($s['slug'] !== $service['slug']) { $others[] = $s; } }
	$others = array_slice($others, ($idx % max(1, count($others) - 2)), 3);
	if (count($others) < 3) { $others = array_slice(array_values(array_filter($all_services, function ($s) use ($service) { return $s['slug'] !== $service['slug']; })), 0, 3); }
	$cols = array_chunk($service['highlights'], 2);
	$page_title = $service['title'] . ' | Rishaan Techno';
	include_once ('elements/header.php');
?>
                <!--======  Start Page Hero Section  ======-->
                    <section class="page-hero bg_cover p-r z-1" data-src="assets/images/innerpage/bg/page-bg.jpg">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-8">
                                    <!--=== Page Content ===-->
                                    <div class="page-content text-center">
                                        <h1><?php echo svc_e($service['title']); ?></h1>
                                        <ul>
                                            <li><a href="index.php">Home</a></li>
                                            <li><a href="services.php">Services</a></li>
                                            <li><?php echo svc_e($service['title']); ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                <!--======  End Page Hero Section  ======-->

                <!--======  Start Service Details Section  ======-->
                    <section class="service-details-sec pt-120 pb-100">
                        <div class="container">
                            <!--=== Service Details Wrapper ===-->
                            <div class="service-details-wrapper">
                                <!--=== Service Main ===-->
                                <div class="service-item-main mb-60">
                                    <div class="service-thumbnail service-hero-img mb-30" data-aos="fade-up" data-aos-duration="800">
                                        <?php echo service_img($service['hero'], $service['title'], $idx); ?>
                                    </div>
                                    <div class="service-content" data-aos="fade-up" data-aos-duration="800">
                                        <h4 class="title"><?php echo svc_e($service['tagline']); ?></h4>
                                        <?php foreach ($service['overview'] as $para): ?>
                                        <p><?php echo svc_e($para); ?></p>
                                        <?php endforeach; ?>

                                        <h3>What&rsquo;s included</h3>
                                        <div class="row">
                                            <?php foreach ($cols as $col): ?>
                                            <div class="col-lg-4">
                                                <ul class="check-list style-one mb-30">
                                                    <?php foreach ($col as $h): ?>
                                                    <li><img src="assets/images/innerpage/service/icon1.png" alt="icon"><?php echo svc_e($h); ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="service-gallery row mb-30">
                                            <?php foreach ($service['gallery'] as $g => $img): ?>
                                            <div class="col-md-4 mb-20">
                                                <?php echo service_img($img, $service['title'] . ' ' . ($g + 1), $idx + $g + 1); ?>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <h3>Our <?php echo svc_e($service['title']); ?> offerings</h3>
                                        <div class="row mb-40">
                                            <?php foreach ($service['features'] as $f): ?>
                                            <div class="col-md-6 mb-30">
                                                <div class="svc-feature-card">
                                                    <h5><?php echo svc_e($f['title']); ?></h5>
                                                    <p><?php echo svc_e($f['text']); ?></p>
                                                </div>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>

                                <!--=== Process ===-->
                                <div class="mb-60" data-aos="fade-up" data-aos-duration="1000">
                                    <h3 class="mb-30">How we work</h3>
                                    <div class="row">
                                        <?php foreach ($service['process'] as $n => $step): ?>
                                        <div class="col-xl-3 col-md-6 mb-30">
                                            <div class="svc-step">
                                                <span class="step-no"><?php echo sprintf('%02d', $n + 1); ?></span>
                                                <h5><?php echo svc_e($step['title']); ?></h5>
                                                <p><?php echo svc_e($step['text']); ?></p>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <!--=== Technologies & Benefits ===-->
                                <div class="row mb-60" data-aos="fade-up" data-aos-duration="1000">
                                    <div class="col-lg-6 mb-30">
                                        <h3 class="mb-25">Technologies we use</h3>
                                        <div class="svc-tags">
                                            <?php foreach ($service['technologies'] as $t): ?>
                                            <span><?php echo svc_e($t); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-30">
                                        <h3 class="mb-25">Key benefits</h3>
                                        <ul class="svc-benefits">
                                            <?php foreach ($service['benefits'] as $b): ?>
                                            <li><?php echo svc_e($b); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>

                                <!--=== CTA ===-->
                                <div class="svc-cta mb-70" data-aos="fade-up" data-aos-duration="1000">
                                    <div>
                                        <h3>Ready to get started with <?php echo svc_e($service['title']); ?>?</h3>
                                        <p>Tell us about your requirements and our team will get back to you with a tailored plan.</p>
                                    </div>
                                    <a href="contact.php" class="theme-btn style-one">Get a Free Consultation<i class="far fa-arrow-right"></i></a>
                                </div>

                                <!--=== Faq Wrapper ===-->
                                <div class="faq-wrapper mb-70">
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="section-title">
                                                <span class="sub-title" data-aos="fade-down" data-aos-duration="1000"><span class="line"></span>Faq</span>
                                                <h2 class="text-anm">Get Every Single <br> Answer From Here</h2>
                                            </div>
                                            <div class="bizzen-button mt-40 mb-5 mb-xl-0" data-aos="fade-up" data-aos-duration="1200">
                                                <a href="faq.php" class="theme-btn style-one">See ALL <i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                        <div class="col-xl-6">
                                            <!--====== Accordion  ======-->
                                            <div class="accordion" id="accordionOne" data-aos="fade-up" data-aos-duration="1000">
                                                <?php foreach ($service['faqs'] as $n => $faq): ?>
                                                <div class="accordion-card style-two mb-20">
                                                    <div class="accordion-header">
                                                        <h6 class="accordion-title<?php echo $n === 0 ? '' : ' collapsed'; ?>" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $n + 1; ?>" aria-expanded="<?php echo $n === 0 ? 'true' : 'false'; ?>">
                                                            <?php echo svc_e($faq['q']); ?>
                                                        </h6>
                                                    </div>
                                                    <div id="collapse<?php echo $n + 1; ?>" class="accordion-collapse collapse<?php echo $n === 0 ? ' show' : ''; ?>" data-bs-parent="#accordionOne">
                                                        <div class="accordion-content">
                                                            <p><?php echo svc_e($faq['a']); ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--=== Previous / Next ===-->
                                <div class="svc-nav mb-70">
                                    <?php if ($prev): ?>
                                    <a href="<?php echo svc_e(service_url($prev)); ?>" class="prev"><small><i class="far fa-arrow-left"></i> Previous Service</small><?php echo svc_e($prev['title']); ?></a>
                                    <?php endif; ?>
                                    <?php if ($next): ?>
                                    <a href="<?php echo svc_e(service_url($next)); ?>" class="next"><small>Next Service <i class="far fa-arrow-right"></i></small><?php echo svc_e($next['title']); ?></a>
                                    <?php endif; ?>
                                </div>

                                <!--=== Other Services ===-->
                                <h3 class="mb-30">Explore other services</h3>
                                <div class="row">
                                    <?php foreach ($others as $o => $os): ?>
                                    <div class="col-xl-4 col-md-6">
                                        <div class="axis-iconic-box style-two mb-30">
                                            <a href="<?php echo svc_e(service_url($os)); ?>" class="service-card-img" aria-label="<?php echo svc_e($os['title']); ?>">
                                                <?php echo service_img($os['image'], $os['title'], $o); ?>
                                            </a>
                                            <div class="content">
                                                <h4 class="title"><a href="<?php echo svc_e(service_url($os)); ?>"><?php echo svc_e($os['title']); ?></a></h4>
                                                <p><?php echo svc_e($os['short']); ?></p>
                                                <a href="<?php echo svc_e(service_url($os)); ?>" class="icon-btn" aria-label="View <?php echo svc_e($os['title']); ?>"><i class="far fa-arrow-right"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </section>
                <!--======  End Service Details Section  ======-->

<?php
    include_once('elements/footer.php')
?>
