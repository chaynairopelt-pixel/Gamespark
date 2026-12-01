<?php
declare(strict_types=1);

require __DIR__ . "/includes/bootstrap.php";

$pageTitle = "Teamtoegang — GameSpark";
$activePage = "login";

include __DIR__ . "/includes/layout-start.php";
?>
<section class="auth-layout">
    <div class="auth-aside cover-violet"><span class="eyebrow">LIAM · BEHEERDER</span><span
            class="auth-aside-mark">✳</span>
        <h2>Alle games.<br>Eén overzicht.</h2>
        <p>Iedereen kan de gedeelde catalogus bekijken en games toevoegen. Alleen Liam kan bestaande games aanpassen of
            verwijderen.</p><span class="auth-aside-small">GAMESPARK · CENTRALE DATABASE</span>
    </div>
    <div class="auth-panel">
        <span class="eyebrow">BEHEERDERSTOEGANG</span>
        <?php if ($isAdmin): ?>
        <h1>Welkom, Liam.</h1>
        <p>Je bent ingelogd. Je kunt games nu bewerken en verwijderen.</p>
        <div class="team-access-card"><a class="button button-primary" href="05-overzicht-games.php">Naar gameoverzicht
                <span>→</span></a></div>
        <?php else: ?>
        <h1>Admin <span>login.</span></h1>
        <p>Log in als Liam om games in de gedeelde bibliotheek te beheren.</p>
        <?php if (
            ($_GET["error"] ?? "") ===
            "credentials"
        ): ?><p class="form-feedback is-error" role="alert">
            Gebruikersnaam of wachtwoord is onjuist.</p><?php endif; ?>
        <?php if (!admin_password_is_configured()): ?>
        <p class="form-feedback is-error" role="alert">De beheerlogin is nog niet ingesteld. Stel
            <code>GAMESPARK_ADMIN_PASSWORD</code> in op de server (minimaal 12 tekens). Zie README voor de
            startinstructies.</p>
        <?php else: ?>
        <form class="admin-login-form" action="admin-auth.php" method="post">
            <input type="hidden" name="action" value="login">
            <input type="hidden" name="_csrf" value="<?php echo e(
                csrf_token(),
            ); ?>">
            <label for="admin-username">Gebruikersnaam</label><input id="admin-username" name="username" value="liam"
                autocomplete="username" required>
            <label for="admin-password">Wachtwoord</label><input id="admin-password" name="password" type="password"
                autocomplete="current-password" minlength="12" required>
            <button class="button button-primary" type="submit">Inloggen als Liam <span>→</span></button>
        </form>
        <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . "/includes/layout-end.php"; ?>
