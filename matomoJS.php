<?php

/**
 * SPDX-License-Identifier: LicenseRef-Qiuwen-PD
 * 
 * @license {@link https://www.qiuwenbaike.cn/wiki/QW:QWPD}
 * @license LicenseRef-Qiuwen-PD {@link https://www.qiuwenbaike.cn/wiki/QW:QWPD}
 */

/**
 * Copyright 2022-2025 Qiuwen Baike Contributors
 * The Work is available under the
 * "Qiuwen Public Domain Licence" (the "Licence");
 * You may obtain a copy of the Licence at
 * 
 * https://www.qiuwenbaike.cn/wiki/QW:QWPD
 * 
 * Read the Licence for details.
 */

function matomoJS()
{
    $ysUserName = $_COOKIE['group0_UserName'] ?? $_COOKIE['group1_UserName'] ?? '';
    $idsite = match ($_SERVER['HTTP_HOST']) {
        'youshou.wiki' => '1',
        'www.youshou.wiki' => '1',
        default => '',
    };

    if ($idsite === '') {
        return '';
    } else {
        return <<<EOF
        <script>(function(b,c,a){var d='&action_name='+a(b.title);c='&url='+a(c.href);var e=a(b.referrer)?'&urlref='+a(b.referrer):'';b='&uid='+a('$ysUserName');a=new XMLHttpRequest;a.open('post','https://matomo.zorua.top/matomo.php?idsite=$idsite&rec=1&send_image=1'+c+d+e+b+'&rand=1');a.send()})(document,location,encodeURIComponent);</script>
        <noscript><img src='https://matomo.zorua.top/matomo.php?idsite=$idsite&rec=1&uid=$ysUserName' width='1' height='1' alt='' /></noscript>
        EOF;
    }
}
