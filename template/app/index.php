<?php
require_once BASE_PATH . '/template/app/layouts/header.php';
?>

<div class="site-main-container">
    <!-- Start top-post Area -->
    <section class="top-post-area pt-10">
        <div class="container no-padding">
            <div class="row small-gutters">
                <div class="col-lg-8 top-post-left">
                    <?php if (isset($topSelectedPosts[0])): ?>
                        <div class="feature-image-thumb relative">
                            <div class="overlay overlay-bg"></div>
                            <img class="img-fluid" src="<?= asset($topSelectedPosts[0]['image']) ?>" alt="<?= $topSelectedPosts[0]['title'] ?>">
                        </div>
                        <div class="top-post-details">
                            <ul class="tags">
                                <li><a href="#"><?= $topSelectedPosts[0]['category_name'] ?></a></li>
                            </ul>
                            <a href="image-post.html">
                                <h3><?= $topSelectedPosts[0]['title'] ?></h3>
                            </a>
                            <ul class="meta">
                                <li><a href="#"><span class="lnr lnr-user"></span><?= $topSelectedPosts[0]['username'] ?></a></li>
                                <li><a href="#"><?= jalali_date($topSelectedPosts[0]['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                                <li><a href="#"><?= $topSelectedPosts[0]['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                            </ul>
                        </div>
                    <?php endif ?>
                </div>
                <div class="col-lg-4 top-post-right">
                    <?php if (isset($topSelectedPosts[1])): ?>
                        <div class="single-top-post">
                            <div class="feature-image-thumb relative">
                                <div class="overlay overlay-bg"></div>
                                <img class="img-fluid" src="<?= asset($topSelectedPosts[1]['image']) ?>" alt="<?= $topSelectedPosts[1]['title'] ?>">
                            </div>
                            <div class="top-post-details">
                                <ul class="tags">
                                    <li><a href="#"><?= $topSelectedPosts[1]['category_name'] ?></a></li>
                                </ul>
                                <a href="image-post.html">
                                    <h4><?= $topSelectedPosts[1]['title'] ?></h4>
                                </a>
                                <ul class="meta">
                                    <li><a href="#"><span class="lnr lnr-user"></span><?= $topSelectedPosts[1]['username'] ?></a></li>
                                    <li><a href="#"><?= jalali_date($topSelectedPosts[1]['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                                    <li><a href="#"> <?= $topSelectedPosts[1]['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                                </ul>
                            </div>
                        </div>
                    <?php endif ?>

                    <?php if (isset($topSelectedPosts[2])): ?>
                        <div class="single-top-post mt-10">
                            <div class="feature-image-thumb relative">
                                <div class="overlay overlay-bg"></div>
                                <img class="img-fluid" src="<?= asset($topSelectedPosts[2]['image']) ?>" alt="<?= $topSelectedPosts[2]['title'] ?>">
                            </div>
                            <div class="top-post-details">
                                <ul class="tags">
                                    <li><a href="#"><?= $topSelectedPosts[2]['category_name'] ?></a></li>
                                </ul>
                                <a href="image-post.html">
                                    <h4><?= $topSelectedPosts[2]['title'] ?></h4>
                                </a>
                                <ul class="meta">
                                    <li><a href="#"><span class="lnr lnr-user"></span><?= $topSelectedPosts[2]['username'] ?></a></li>
                                    <li><a href="#"><?= jalali_date($topSelectedPosts[2]['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                                    <li><a href="#"><?= $topSelectedPosts[2]['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                                </ul>
                            </div>
                        </div>
                    <?php endif ?>
                </div>
                <div class="col-lg-12">
                    <?php if (!empty($breakingNews)): ?>
                        <div class="news-tracker-wrap">
                            <h6>
                                <span>خبر فوری:</span> <a href="<?= url('show-post/' . $breakingNews['id']) ?>"><?= $breakingNews['title'] ?></a>
                            </h6>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </section>
    <!-- End top-post Area -->
    <!-- Start latest-post Area -->
    <section class="latest-post-area pb-120">
        <div class="container no-padding">
            <div class="row">
                <div class="col-lg-8 post-list">
                    <!-- Start latest-post Area -->
                    <div class="latest-post-wrap">
                        <h4 class="cat-title">آخرین اخبار</h4>
                        <?php foreach ($latestPosts as $post): ?>
                            <div class="single-latest-post row align-items-center">
                                <div class="col-lg-5 post-left">
                                    <div class="feature-img relative">
                                        <div class="overlay overlay-bg"></div>
                                        <img class="img-fluid" src="<?= asset($post['image']) ?>" alt="<?= $post['title'] ?>">
                                    </div>
                                    <ul class="tags">
                                        <li>
                                            <a href="#">
                                                <?= $post['category_name'] ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-lg-7 post-right">
                                    <a href="image-post.html">
                                        <h4><?= $post['title'] ?></h4>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#"><span class="lnr lnr-user"></span><?= $post['username'] ?></a></li>
                                        <li><a href="#"><?= jalali_date($post['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                                        <li><a href="#"> <?= $post['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                                    </ul>
                                    <p class="excert">
                                        <?= substr($post['summary'], 0, 180) ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                    <!-- End latest-post Area -->

                    <!-- Start banner-ads Area -->
                    <?php if (!empty($bodyBanner)): ?>
                        <div class="col-lg-12 ad-widget-wrap mt-30 mb-30">
                            <img class="img-fluid" src="<?= asset($bodyBanner['image']) ?>"
                                alt="<?= $bodyBanner['url'] ?>">
                        </div>
                    <?php endif ?>
                    <!-- End banner-ads Area -->
                    <!-- Start popular-post Area -->
                    <div class="popular-post-wrap">
                        <h4 class="title">اخبار پربازدید</h4>
                        <?php if (!empty($popularPosts[0])): ?>
                            <div class="feature-post relative">
                                <div class="feature-img relative">
                                    <div class="overlay overlay-bg"></div>
                                    <img class="img-fluid"
                                        src="<?= asset($popularPosts[0]['image']) ?>"
                                        alt="<?= $popularPosts[0]['title'] ?>">
                                </div>
                                <div class="details">
                                    <ul class="tags">
                                        <li>
                                            <a href="#">
                                                <?= $popularPosts[0]['category_name'] ?>
                                            </a>
                                        </li>
                                    </ul>
                                    <a href="image-post.html">
                                        <h3><?= $popularPosts[0]['title'] ?></h3>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#"><span class="lnr lnr-user"></span><?= $popularPosts[0]['username'] ?></a></li>
                                        <li><a href="#"><?= jalali_date($popularPosts[0]['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                                        <li><a href="#"><?= $popularPosts[0]['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                                    </ul>
                                </div>
                            </div>
                        <?php endif ?>
                        <div class="row mt-20 medium-gutters">
                            <?php if (!empty($popularPosts[1])): ?>
                                <div class="col-lg-6 single-popular-post">
                                    <div class="feature-img-wrap relative">
                                        <div class="feature-img relative">
                                            <div class="overlay overlay-bg"></div>
                                            <img class="img-fluid"
                                                src="<?= asset($popularPosts[1]['image']) ?>"
                                                alt="<?= $popularPosts[1]['title'] ?>">
                                        </div>
                                        <ul class="tags">
                                            <li>
                                                <a href="#">
                                                    <?= $popularPosts[1]['category_name'] ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="details">
                                        <a href="image-post.html">
                                            <h4><?= $popularPosts[1]['title'] ?></h4>
                                        </a>
                                        <ul class="meta">
                                            <li><a href="#"><span class="lnr lnr-user"></span><?= $popularPosts[1]['username'] ?></a></li>
                                            <li><a href="#"><?= jalali_date($popularPosts[1]['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                                            <li><a href="#"> <?= $popularPosts[1]['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif ?>
                            <?php if (!empty($popularPosts[2])): ?>
                                <div class="col-lg-6 single-popular-post">
                                    <div class="feature-img-wrap relative">
                                        <div class="feature-img relative">
                                            <div class="overlay overlay-bg"></div>
                                            <img class="img-fluid"
                                                src="<?= asset($popularPosts[2]['image']) ?>"
                                                alt="<?= $popularPosts[2]['title'] ?>">
                                        </div>
                                        <ul class="tags">
                                            <li><a href="#"><?= $popularPosts[2]['category_name'] ?></a></li>
                                        </ul>
                                    </div>
                                    <div class="details">
                                        <a href="image-post.html">
                                            <h4><?= $popularPosts[2]['title'] ?></h4>
                                        </a>
                                        <ul class="meta">
                                            <li><a href="#"><span class="lnr lnr-user"></span><?= $popularPosts[2]['username'] ?></a></li>
                                            <li><a href="#"><?= jalali_date($popularPosts[2]['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                                            <li><a href="#"><?= $popularPosts[2]['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif ?>
                        </div>
                    </div>
                    <!-- End popular-post Area -->
                </div>
                <div class="col-lg-4">
                    <div class="sidebars-area">
                        <div class="single-sidebar-widget editors-pick-widget">
                            <h6 class="title">انتخاب سردبیر</h6>
                            <div class="editors-pick-post">
                                <div class="feature-img-wrap relative">
                                    <div class="feature-img relative">
                                        <div class="overlay overlay-bg"></div>
                                        <img class="img-fluid" src="img/e1.jpg" alt="">
                                    </div>
                                    <ul class="tags">
                                        <li><a href="#">دسته بندی</a></li>
                                    </ul>
                                </div>
                                <div class="details">
                                    <a href="image-post.html">
                                        <h4 class="mt-20">عنوان</h4>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#"><span class="lnr lnr-user"></span>ادمین</a></li>
                                        <li><a href="#">۱۳۳۹/۲/۴<span class="lnr lnr-calendar-full"></span></a></li>
                                        <li><a href="#">۵<span class="lnr lnr-bubble"></span></a></li>
                                    </ul>
                                    <p class="excert">
                                        خلاصه متن خبر
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="single-sidebar-widget ads-widget">
                            <img class="img-fluid" src="img/sidebar-ads.jpg" alt="">
                        </div>

                        <div class="single-sidebar-widget most-popular-widget">
                            <h6 class="title">پر بحث ترین ها</h6>
                            <div class="single-list flex-row d-flex">
                                <div class="thumb">
                                    <img src="img/m1.jpg" alt="">
                                </div>
                                <div class="details">
                                    <a href="image-post.html">
                                        <h6>عنوان خبر</h6>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#">۱۳۳۹/۲/۴<span class="lnr lnr-calendar-full"></span></a></li>
                                        <li><a href="#">۱۰۰<span class="lnr lnr-bubble"></span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="single-list flex-row d-flex">
                                <div class="thumb">
                                    <img src="img/m1.jpg" alt="">
                                </div>
                                <div class="details">
                                    <a href="image-post.html">
                                        <h6>عنوان خبر</h6>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#">۱۳۳۹/۲/۴<span class="lnr lnr-calendar-full"></span></a></li>
                                        <li><a href="#">۱۰۰<span class="lnr lnr-bubble"></span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="single-list flex-row d-flex">
                                <div class="thumb">
                                    <img src="img/m1.jpg" alt="">
                                </div>
                                <div class="details">
                                    <a href="image-post.html">
                                        <h6>عنوان خبر</h6>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#">۱۳۳۹/۲/۴<span class="lnr lnr-calendar-full"></span></a></li>
                                        <li><a href="#">۱۰۰<span class="lnr lnr-bubble"></span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="single-list flex-row d-flex">
                                <div class="thumb">
                                    <img src="img/m1.jpg" alt="">
                                </div>
                                <div class="details">
                                    <a href="image-post.html">
                                        <h6>عنوان خبر</h6>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#">۱۳۳۹/۲/۴<span class="lnr lnr-calendar-full"></span></a></li>
                                        <li><a href="#">۱۰۰<span class="lnr lnr-bubble"></span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End latest-post Area -->
</div>

<?php
require_once BASE_PATH . '/template/app/layouts/footer.php';
?>