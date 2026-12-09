<?php
/** Pás s nadpisem pro vnitřní stránky. $args: title, sub, kicker */
$title = $args['title'] ?? get_the_title();
?>
<div class="page-hero">
    <div class="wrap">
        <?php if (!empty($args['kicker'])) : ?><p class="kicker"><?php echo esc_html($args['kicker']); ?></p><?php endif; ?>
        <h1 class="cond"><?php echo esc_html($title); ?></h1>
        <?php if (!empty($args['sub'])) : ?><p class="sub"><?php echo esc_html($args['sub']); ?></p><?php endif; ?>
    </div>
</div>
