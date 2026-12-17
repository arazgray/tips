<?php
if ( post_password_required() ) {
    return;
}
?>
<div class="container">
    <?php if ( have_comments() ) : ?>
        <ol class="comment-list">
            <?php wp_list_comments( array( 'avatar_size' => 0 ) ); ?>
        </ol>
        <?php the_comments_pagination(); ?>
    <?php endif; ?>
    <?php comment_form( array(
        'class_form' => 'comment-form',
        'comment_field' => '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Your comment', 'tips' ) . '</label><textarea id="comment" class="form-control" name="comment" required dir="auto"></textarea></p>',
    ) ); ?>
</div>
