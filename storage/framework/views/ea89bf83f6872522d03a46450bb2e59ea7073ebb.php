<?php if($articles->total() === 0): ?>
<div class="block-box load-more-btn">
    <a href="javascript:" class="item-btn"><i class="icofont-refresh"></i>No Articles Found.</a>
</div>
<?php endif; ?>

<?php use Illuminate\Support\Str;?>
<?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="block-box post-view">
            <div class="post-header">
                <div class="media">
                    <div class="media-body">
                        <div class="user-title">
                            <a href="<?php echo e(route('user.brand-profile', ['company_id' => $article->company_id])); ?>">
                                <i class="icofont-check"></i> posted by 
                                <a href="<?php echo e(route('user.brand-profile', ['company_id' => $article->company_id])); ?>">
                                    <?php echo e($article->company_name); ?>

                                </a>
                            </a>
                        </div>
                        <ul class="entry-meta">
                            <li class="meta-privacy"><i class="icofont-world"></i> Public</li>
                            <li class="meta-time"><i class="icofont-calendar"></i> <?php echo e($article->created_at); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="post-body">
              <a href="<?php echo e(route('news-feed.show', ['id' => $article->id, 'slug' => Str::slug($article->article_title)])); ?>">  
                <h5><?php echo e($article->article_title); ?></h5>
            </a>
                <p><?php echo e($article->content); ?></p>
                
                <?php if($article->navigation_link): ?>
                <?php 
                $prefix = 'www.';
                $str = $article->navigation_link;
                if (substr($str, 0, strlen($prefix)) == $prefix) {
                    $str = substr($str, strlen($prefix));
                } 
                ?>
                <p>Check it out at: <a href="<?php echo e($str); ?>" target="_blank"><?php echo e($article->navigation_link); ?></a></p>
                <?php endif; ?>
                
                <?php if($article->enquiry_number): ?>
                <p>Call Us: <a href="tel:<?php echo e($article->enquiry_number); ?>" target="_blank"><?php echo e($article->enquiry_number); ?></a></p>
                <?php endif; ?>
                
                <!-- Debug Media Information -->
                
                
                
            <?php if($article->media->count() > 0): ?>
                <!-- Debug Media Information -->
                

                <?php if($article->media->count() == 1): ?>
                    <div class="post-img">
                        <?php $__currentLoopData = $article->media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $media): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if((int) $media->media_type === 1): ?>
                                <img src="<?php echo e(\App\Services\ImageUploadService::resolveUrl($media->media_path)); ?>" 
                                    alt="<?php echo e($article->article_title); ?>"
                                    onerror="this.style.display='none'; console.log('Image failed to load: <?php echo e($media->media_path); ?>')" />
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <ul class="post-img-list">
                        <?php $__currentLoopData = $article->media; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $media): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if((int) $media->media_type === 1): ?>
                                <li>
                                    <a href="<?php echo e(\App\Services\ImageUploadService::resolveUrl($media->media_path)); ?>" target="_blank">
                                        <img src="<?php echo e(\App\Services\ImageUploadService::resolveUrl($media->media_path)); ?>"
                                            alt="<?php echo e($article->article_title); ?>"
                                            onerror="this.style.display='none'; console.log('Image failed to load: <?php echo e($media->media_path); ?>')" />
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
            <?php else: ?>
                <div class="post-img">
                    <img src="https://via.placeholder.com/600x400/4a6cf7/ffffff?text=No+Image+Available" alt="No Image Available"/>
                </div>
            <?php endif; ?>
                
                <div class="post-meta-wrap">
                    <div class="post-meta">
                        <div class="post-reaction">
                            <div class="reaction-icon">
                                <img src="<?php echo e(asset('assets/user/media/figure/reaction_1.png')); ?>" alt="icon">
                            </div>
                            <div class="meta-text">15</div>
                        </div>
                    </div>
                    <div class="post-meta">
                        <div class="meta-text">2 Comments</div>
                        <div class="meta-text">05 Share</div>
                    </div>
                </div>
           </div>
            <div class="post-footer">
                <ul>
                    <li class="post-react">
                        <a href="#"><i class="icofont-thumbs-up"></i>React!</a>
                    </li>
                    <li><a href="#"><i class="icofont-comment"></i>Comment</a></li>
                    <li class="post-share">
                        <a href="javascript:void(0);" class="share-btn"><i class="icofont-share"></i>Share</a>
                        <ul class="share-list">
                            <li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo e(route('user.news-feed', ['article_title' => $article->article_title])); ?>" class="color-fb"><i class="icofont-facebook"></i></a>
                            </li>
                            <li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo e(route('user.news-feed', ['article_title' => $article->article_title])); ?>" class="color-linkedin"><i class="icofont-linkedin"></i></a>
                            </li>
                            <li><a href="whatsapp://send?text=<?php echo e($article->article_title.', '.$article->content); ?>" data-action="share/whatsapp/share" class="color-whatsapp"><i class="icofont-brand-whatsapp"></i></a></li>
                            <li><a href="https://twitter.com/intent/tweet?url=<?php echo e(route('user.news-feed', ['article_title' => $article->article_title])); ?>&text=<?php echo e($article->article_title.', '.$article->content); ?>" class="color-twitter"><i class="icofont-twitter"></i></a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php if($articles->nextPageUrl()): ?>
    <div class="block-box load-more-btn">
        <a href="<?php echo e($articles->nextPageUrl()); ?>" class="item-btn"><i
                class="icofont-refresh"></i>Load More Posts</a>
    </div>
<?php endif; ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/news-feed/result.blade.php ENDPATH**/ ?>