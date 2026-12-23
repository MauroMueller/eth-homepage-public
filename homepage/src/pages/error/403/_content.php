<?php
return function() use ($page) { ?>
    <?php $err_t = App::lang()->page('error'); ?>
    <?php
        $h1 = $err_t['h1'] . ' 403';
        if ($phrase = $err_t['403_phrase'] ?? false) $h1 .= ' – ' . $phrase;
    ?>
    <h1><?php echo htmlspecialchars($h1); ?></h1>
    <p>
        <?php echo htmlspecialchars($err_t['p_start']); ?>
        <a class="text-link" href="/account/login?return=<?php
            echo htmlspecialchars(
                urlencode($_SERVER['REQUEST_URI']),
                ENT_QUOTES,
                'UTF-8',
            );
        ?>"><?php echo htmlspecialchars($err_t['log_in']); ?></a>,
        <a class="text-link" href="<?php echo safe_relative_url(null); ?>"><?php
            echo htmlspecialchars($err_t['go_home']);
        ?></a>
        <?php echo htmlspecialchars($err_t['or']); ?>
        <a class="text-link" href="javascript:history.back()"><?php
            echo htmlspecialchars($err_t['go_back']);
        ?></a>.
    </p>
<?php } ?>
