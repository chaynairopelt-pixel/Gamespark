<?php
    declare (strict_types = 1);

    require __DIR__ . '/includes/bootstrap.php';

    $page       = 'about';
    $pageTitle  = 'Over GameSpark';
    $activePage = 'about';

    include __DIR__ . '/includes/layout-start.php';
?>
<section class="about-hero">
    <div class="about-art"><span class="about-art-ring"></span><span class="about-art-star">✳</span><span
            class="about-art-caption">GAME<br>REVIEWS<br>TEAM</span><span class="about-art-coord">GAMESPARK · SHARED
            DATABASE</span></div>
    <div class="about-copy"><span class="eyebrow">OVER GAMESPARK</span>
        <h1>Een helder beeld<br><span>voor Liam &amp; team.</span></h1>
        <p>Liam test games, schrijft korte reviews en deelt zijn ervaringen met GameSpark. Met dit centrale overzicht
            kan het team zien welke titels hij al heeft gespeeld en wat hij nog wil proberen.</p>
        <p>Platform, genre, speelstatus en rating staan samen op één plek. Collega’s gebruiken die informatie als
            inspiratie voor reviews en aanbevelingen.</p><a class="button button-primary" href="02-games.php">Bekijk het
            overzicht <span>↗</span></a>
    </div>
</section>
<section class="values-grid">
    <article><span class="value-icon">◈</span>
        <h2>Speelvoortgang</h2>
        <p>Zie in één oogopslag wat Liam al heeft gespeeld, bezit of nog op de wishlist heeft.</p>
    </article>
    <article><span class="value-icon">✳</span>
        <h2>Reviewinspiratie</h2>
        <p>Korte beschrijvingen en ratings helpen collega’s bij reviews en gametips.</p>
    </article>
    <article><span class="value-icon">⌁</span>
        <h2>Eén gedeelde lijst</h2>
        <p>Iedereen bekijkt dezelfde games in de centrale database, niet een privécollectie.</p>
    </article>
</section>
<?php include __DIR__ . '/includes/layout-end.php'; ?>