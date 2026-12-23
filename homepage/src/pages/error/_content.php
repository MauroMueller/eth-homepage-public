<?php
return function() use ($page) { ?>
    <?php $t = App::lang()->page($page['current_page']); ?>
    <?php
        $h1 = $t['h1'] . ' ' . $page['err_code'];
        if ($phrase = $t[$page['err_code'] . '_phrase'] ?? false) $h1 .= ' – ' . $phrase;
    ?>
    <h1><?php echo htmlspecialchars($h1); ?></h1>
    <p>
        <?php echo htmlspecialchars($t['p_start']); ?>
        <a class="text-link" href="<?php echo safe_relative_url(null); ?>"><?php
            echo htmlspecialchars($t['go_home']);
        ?></a>
        <?php echo htmlspecialchars($t['or']); ?>
        <a class="text-link" href="javascript:history.back()"><?php
            echo htmlspecialchars($t['go_back']);
        ?></a>.
    </p>
<?php } ?>
