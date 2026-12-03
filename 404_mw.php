<?php
header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: s-maxage=600, max-age=600');

# getYear()
require_once __DIR__ . \DIRECTORY_SEPARATOR . 'getYear.php';

# matomoJS()
require_once __DIR__ . \DIRECTORY_SEPARATOR . 'matomoJS.php';

# Guess Target
require_once __DIR__ . \DIRECTORY_SEPARATOR . '404_guessTarget.php';
?>
<!DOCTYPE html>
<html lang="zh">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <link rel="sourcecode" href="https://github.com/TopRealm/YsArchives-Errorpages" />
    <link rel="copyright" href="https://creativecommons.org/licenses/by-sa/4.0/" />
    <link rel="license" href="https://www.gnu.org/licenses/old-licenses/gpl-2.0.en.html" />
    <link rel="icon" href="/favicon.ico" />
    <title>HTTP 404 页面未找到 - 有兽档案馆，开放的有兽焉wiki</title>
    <style>
*{margin:0;padding:0}
html{width:100%;background:#fff;color:#000;font-family:"Noto Serif","Source Serif","Noto Serif SC","Source Han Serif SC",Times New Roman,Times,STSong,SimSun,serif;line-height:1.75}
body,html{min-height:100vh}
body{display:flex;margin:0 auto;max-width:83vw;flex-wrap:wrap;flex-direction:column;justify-content:space-between}
header{margin:10vh 0 0;padding-bottom:1em;border-bottom:5px solid #328c60}
a img{border:0}
main {
    background: #f8faf9; /* 浅绿背景 */
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(50, 140, 96, 0.1); /* 绿色系阴影 */
    padding: 2.5rem;
    margin-top: 2rem;
    margin-bottom: 2rem;
}

main h1 {
    font-size: 2.2rem;
    color: #2d7353; /* 深于header绿色 */
    line-height: 1.3;
    border-bottom: 2px solid #e0efe8; /* 浅绿分隔线 */
    padding-bottom: 1rem;
    margin-bottom: 1.5rem;
}

main h1 em {
    color: #4a9b78; /* 主绿色调 */
    font-size: 1.1rem;
}

main p {
    margin: 1.2rem 0;
    color: #3a3a3a; /* 深灰保持可读性 */
    line-height: 1.8;
}

main b {
    color: #328c60; /* 使用header绿色 */
    padding: 0.2rem 0.4rem;
    background: #e8f5f0; /* 浅绿背景突出 */
    border-radius: 4px;
}

a {
    transition: all 0.2s ease;
    color:#36c;text-decoration:none;
}

main a{border-bottom: 1px dashed rgba(54, 204, 204, 0.3); /* 蓝色虚线装饰 */}

a:hover {
    color: #2a8a5c; /* 悬停绿色 */
    text-decoration: none;
    border-bottom-style: solid;
}
em,footer{color:#777;font-style:normal}
footer{margin:0 0 10vh;padding-top:1em;border-top:1px solid #eaecf0;font-size:.9em}
.footer-links a{margin-right:.5em;white-space:nowrap}
footer .footer-buttons{display:flex;margin-top:.5em;gap:.5em;flex-wrap:wrap;flex-direction:row;justify-content:flex-end}

@media (max-width: 768px) {
    main {
        padding: 1.5rem;
        margin-top: 1rem;
        margin-bottom: 1rem;
    }
    main h1 {
        font-size: 1.8rem;
    }
}

@media (prefers-color-scheme: dark) {
    html {
        background: #121212;
        color: #e0e0e0;
    }
    header {
        border-bottom-color: #2d7353;
    }
    main {
        background: #1e1e1e;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
    }
    main h1 {
        color: #6bc29a;
        border-bottom-color: #2d3833;
    }
    main h1 em {
        color: #8fd4b0;
    }
    main p {
        color: #cccccc;
    }
    main b {
        color: #8fd4b0;
        background: #2d3833;
    }
    a {
        color: #66b3ff;
    }
    main a {
        border-bottom-color: rgba(102, 179, 255, 0.3);
    }
    a:hover {
        color: #6bc29a;
    }
    em, footer {
        color: #aaa;
    }
    footer {
        border-top-color: #333;
    }
    /* 针对黑色文字Logo的反色处理 */
    header img[src*="%E6%96%87%E5%AD%97%E6%A0%87%E5%BF%97"] {
        filter: brightness(0) invert(1);
    }

    /* Footer图片适配 */
    footer .footer-buttons img[src*="cc-by-sa"] {
        filter: brightness(0) invert(1);
    }
    footer .footer-buttons img[src*="SafeLine"] {
        filter: invert(1) hue-rotate(180deg);
    }
}
    </style>
</head>
<header>
    <a href="https://youshou.wiki" title="有兽档案馆">
        <img src="https://image.youshou.wiki/e/e1/%E6%9C%89%E5%85%BD%E6%A1%A3%E6%A1%88%E9%A6%86%E7%BB%BF%E8%89%B2%E5%9B%BE%E4%B9%A6Logo.svg"
            width="50" height="50" alt="有兽档案馆 - 开源的有兽焉wiki" />
        <img src="https://image.youshou.wiki/4/4f/%E6%9C%89%E5%85%BD%E6%A1%A3%E6%A1%88%E9%A6%86%E6%96%87%E5%AD%97%E6%A0%87%E5%BF%97.svg"
            width="150" height="50" alt="有兽档案馆 - 开源的有兽焉wiki" />
    </a>
</header>
<main>
    <h1>
        页面未找到<em>（HTTP 404）</em><br>Not Found
    </h1>
    <p>
        很抱歉，我们未能找到您所访问的网址。<br>Sorry, the page you are looking for could not be found.
    </p>
    <p>
        您是否想要访问<a href="<?php echo getTarget()['encTarget']; ?>"><?php echo getTarget()['decTarget']; ?></a>？<br>
        Did you want to visit <a href="<?php echo getTarget()['encTarget']; ?>"><?php echo getTarget()['decTarget']; ?></a>?
    </p>
    <p>
        若您有任何疑问，请联系QQ群：<b>643632328</b>。<br>Any inquires should be sent to <b>643632328</b>.
    </p>
    <p>
        您可以返回<a href="/">首页</a>。<br>You may turn back to the <a href="/">home page</a>.
    </p>
</main>
<footer>
    <div class="footer-copyright">
        <p>© 2023 - <?php echo getYear(); ?> 有兽档案馆</p>
        <p>
            有兽档案馆原创文字、图形、图文组合，均是本网站运营者或其关联实体的标志或注册标志。<br>
有兽档案馆内出现的类似“有兽焉®”、“有兽焉”Logo、分子互动“FENZ”Logo、“非人哉®”等，是分子互动的注册商标。其权利归北京分子互动文化传播有限公司（FENZ, Inc.）所有，其他商标如在本站内展现，商标权利归其权利人所有。
        </p>
    </div>
    <div class="footer-links">
        <a class="ysliblink ysliblink-about"
            href="https://youshou.wiki/wiki/LIB:ABOUT" target="_blank">关于有兽档案馆</a>
        <a class="ysliblink ysliblink-tos" href="https://youshou.wiki/wiki/LIB:TOS"
            rel="noreferrer noopener" target="_blank">用户协议</a>
        <a class="ysliblink ysliblink-pipp"
            href="https://youshou.wiki/wiki/LIB:PIPP"
            rel="noreferrer noopener" target="_blank">隐私保护</a>
        <a class="source source-code" href="https://github.com/TopRealm/YsArchives-Errorpages" rel="noreferrer noopener"
            target="_blank">错误页面源码地址（GNU ver.2）</a>
        <a class="govlink govlink-icp" href="https://beian.miit.gov.cn/" rel="noreferrer noopener"
            target="_blank">晋ICP备2023005192号</a>
    </div>
    <div class="footer-buttons">
        <a href="https://youshou.wiki/" title="有兽档案馆授权协议" target="_blank" rel="noopener noreferrer"><img
                alt="授权协议" width="88" height="31"
                src="https://youshou.wiki/resources/assets/cc-by-sa.svg" /></a>
    </div>
</footer>
<?php echo matomoJS(); ?>

</html>