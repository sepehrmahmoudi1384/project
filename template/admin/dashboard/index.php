<?php
require_once BASE_PATH . '/template/admin/layouts/header.php';
?>

<div class="row mt-3">

    <div class="col-sm-6 col-lg-3">
        <a href="<?= url('admin/category') ?>" class="text-decoration-none">
            <div class="card text-white bg-gradiant-green-blue mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>
                        <i class="fas fa-clipboard-list"></i> Categories</span> <span class="badge badge-pill right"><?= $categoryCount ?></span>
                </div>
                <div class="card-body">
                    <section class="font-12 my-0"><i class="fas fa-clipboard-list"></i> GO TO Categories!</section>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-3">
        <a href="<?= url('admin/user') ?>" class="text-decoration-none">
            <div class="card text-white bg-juicy-orange mb-3">
                <div class="card-header d-flex justify-content-between align-items-center"><span><i class="fas fa-users"></i> Users</span> <span class="badge badge-pill right"><?= $userCount ?></span></div>
                <div class="card-body">
                    <section class="d-flex justify-content-between align-items-center font-12">
                        <span class=""><i class="fas fa-users-cog"></i> Admin <span class="badge badge-pill mx-1"></span><?= $adminCount ?></span>
                        <span class=""><i class="fas fa-user"></i> All Users <span class="badge badge-pill mx-1"></span><?= $totalUserCount ?></span>
                    </section>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-3">
        <a href="<?= url('admin/post') ?>" class="text-decoration-none">
            <div class="card text-white bg-dracula mb-3">
                <div class="card-header d-flex justify-content-between align-items-center"><span><i class="fas fa-newspaper"></i> Article</span> <span class="badge badge-pill right"><?= $postCount ?></span></div>
                <div class="card-body">
                    <section class="d-flex justify-content-between align-items-center font-12">
                        <span class=""><i class="fas fa-bolt"></i> Views <span class="badge badge-pill mx-1"><?= $postViews ?></span></span>
                    </section>
                </div>
            </div>
        </a>
    </div>
    <div class="col-sm-6 col-lg-3">
        <a href="<?= url('admin/comment') ?>" class="text-decoration-none">
            <div class="card text-white bg-neon-life mb-3">
                <div class="card-header d-flex justify-content-between align-items-center"><span><i class="fas fa-comments"></i> Comment</span> <span class="badge badge-pill right"><?= $commentCount ?></span></div>
                <div class="card-body">
                    <!--                        <h5 class="card-title">Info card title</h5>-->
                    <section class="d-flex justify-content-between align-items-center font-12">
                        <span class=""><i class="far fa-eye-slash"></i> Unseen <span class="badge badge-pill mx-1"><?= $unseenComment ?></span></span>
                        <span class=""><i class="far fa-check-circle"></i> Approved <span class="badge badge-pill mx-1"><?= $approvedComment ?></span></span>
                    </section>
                </div>
            </div>
        </a>
    </div>

</div>


<div class="row mt-2">
    <div class="col-4">
        <h2 class="h6 pb-0 mb-0">
            Most viewed posts
        </h2>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>title</th>
                        <th>view</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mostViewedPosts as $post): ?>
                        <tr>
                            <td>
                                <a class="text-primary" href="<?= url('admin/post/edit/' . $post['id']) ?>">
                                    <?= $post['id'] ?>
                                </a>
                            </td>
                            <td>
                                <?= substr($post['title'], 0, 20) ?>...
                            </td>
                            <td><span class="badge badge-secondary"><?= $post['view'] ?></span></td>
                        </tr>
                    <?php endforeach ?>

                </tbody>
            </table>
        </div>
    </div>
    <div class="col-4">
        <h2 class="h6 pb-0 mb-0">
            Most commented posts

        </h2>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>title</th>
                        <th>comment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($mostCommentedPosts as $post): ?>
                        <tr>
                            <td>
                                <a class="text-primary" href="<?= url('admin/post/edit/' . $post['post_id']) ?>">
                                    <?= $post['post_id'] ?>
                                </a>
                            </td>
                            <td>
                                <?= substr($post['post_title'], 0, 20) ?>...
                            </td>
                            <td><span class="badge badge-success"><?= $post['comment_count'] ?></span></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-4">
        <h2 class="h6 pb-0 mb-0">
            Comments
        </h2>
        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>username</th>
                        <th>comment</th>
                        <th>status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lastComments as $comment): ?>
                        <tr>
                            <td>
                                <a class="text-primary" href="complete-this!!!">
                                    <?= $comment['comment_id'] ?>
                                </a>
                            </td>
                            <td>
                                <?= substr($comment['username'], 0, 10) ?>...
                            </td>
                            <td>
                                <?= mb_substr($comment['comment'], 0, 15) ?>...
                            </td>
                            <td>
                                <?php switch ($comment['status']) {
                                    case 'approved': ?>
                                        <span class="badge badge-success">Approved</span>
                                        <?php break; ?>
                                    <?php
                                    case 'seen': ?>
                                        <span class="badge badge-primary">Seen</span>
                                        <?php break; ?>
                                    <?php
                                    case 'unseen': ?>
                                        <span class="badge badge-danger">Unseen</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
require_once BASE_PATH . '/template/admin/layouts/footer.php';
?>