 <div class="col-lg-4">
     <div class="sidebars-area">
         <div class="single-sidebar-widget editors-pick-widget">
             <h6 class="title">انتخاب سردبیر</h6>
             <?php if (!empty($topSelectedPosts[0])): ?>
                 <div class="editors-pick-post">
                     <div class="feature-img-wrap relative">
                         <div class="feature-img relative">
                             <div class="overlay overlay-bg"></div>
                             <img class="img-fluid"
                                 src="<?= asset($topSelectedPosts[0]['image']) ?>"
                                 alt="<?= $topSelectedPosts[0]['title'] ?>">
                         </div>
                         <ul class="tags">
                             <li><a href="#"><?= $topSelectedPosts[0]['category_name'] ?></a></li>
                         </ul>
                     </div>
                     <div class="details">
                         <a href="image-post.html">
                             <h4 class="mt-20"><?= $topSelectedPosts[0]['title'] ?></h4>
                         </a>
                         <ul class="meta">
                             <li><a href="#"><span class="lnr lnr-user"></span><?= $topSelectedPosts[0]['username'] ?></a></li>
                             <li><a href="#"><?= jalali_date($topSelectedPosts[0]['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                             <li><a href="#"><?= $topSelectedPosts[0]['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                         </ul>
                     </div>
                 </div>
             <?php endif ?>
         </div>

         <?php if (!empty($sidebarBanner)): ?>
             <div class="single-sidebar-widget ads-widget">
                 <a href="<?= $sidebarBanner['url'] ?>">
                     <img class="img-fluid"
                         src="<?= asset($sidebarBanner['image']) ?>"
                         alt="<?= $sidebarBanner['url'] ?>">
                 </a>
             </div>
         <?php endif ?>

         <div class="single-sidebar-widget most-popular-widget">
             <h6 class="title">پر بحث ترین ها</h6>
             <?php foreach ($mostCommentedPosts as $post): ?>
                 <div class="single-list flex-row d-flex">
                     <div class="thumb">
                         <img 
                            src="<?= asset($post['image']) ?>" 
                            alt="<?= $post['title'] ?>"
                            width="120"
                            height="80">
                     </div>
                     <div class="details">
                         <a href="image-post.html">
                             <h6><?= $post['title'] ?></h6>
                         </a>
                         <ul class="meta">
                             <li><a href="#"><?= jalali_date($post['created_at']) ?><span class="lnr lnr-calendar-full"></span></a></li>
                             <li><a href="#"><?= $post['comments_count'] ?><span class="lnr lnr-bubble"></span></a></li>
                         </ul>
                     </div>
                 </div>
             <?php endforeach ?>
         </div>

     </div>
 </div>