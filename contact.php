<?php
declare(strict_types=1);

require __DIR__ . "/includes/bootstrap.php";

$pageTitle = "Contact — GameSpark";
$activePage = "contact";

include __DIR__ . "/includes/layout-start.php";
?>
<section class="page-intro compact-intro"><span class="eyebrow">WE HOREN GRAAG VAN JE</span>
    <h1>Even <span>bijpraten?</span></h1>
    <p>Een vraag, idee of game die we echt moeten proberen? Stuur ons een bericht.</p>
</section>
<section class="contact-layout">
    <form class="contact-form" id="contact-form">
        <div class="form-columns">
            <label><span class="field-label">Je naam <span>*</span></span><input name="name" autocomplete="name" required
                    placeholder="Hoe mogen we je noemen?"></label>
            <label><span class="field-label">E-mailadres <span>*</span></span><input name="email" type="email" autocomplete="email" required
                    placeholder="jij@voorbeeld.nl"></label>
            <label class="subject-field"><span class="field-label">Onderwerp <span>*</span></span><select name="subject" required>
                    <option value="">Kies een onderwerp</option>
                    <option>Algemene vraag</option>
                    <option>Idee of suggestie</option>
                    <option>Probleem met mijn collectie</option>
                    <option>Anders</option>
                </select></label>
            <label class="message-field"><span class="field-label">Je bericht <span>*</span></span><textarea name="message" rows="6" required
                    placeholder="Vertel ons waar je mee zit..."></textarea></label>
        </div>
        <p class="form-feedback" id="contact-feedback" role="status" hidden></p>
        <button class="button button-primary" type="submit">Verstuur bericht <span>→</span></button>
    </form>
    <aside class="contact-aside"><span class="eyebrow">CONTACTGEGEVENS</span>
        <div class="contact-detail"><span>✉</span>
            <div><small>E-MAIL</small><a href="mailto:info@gamespark.nl">info@gamespark.nl</a></div>
        </div>
        <div class="contact-detail"><span>◷</span>
            <div><small>REACTIETIJD</small>
                <p>We reageren binnen 2 werkdagen.</p>
            </div>
        </div>
        <div class="contact-detail"><span>⌖</span>
            <div><small>GAMESPARK</small>
                <p>Bergen op Zoom, Nederland</p>
            </div>
        </div>
        <div class="contact-aside-art"><span>GG</span><small>LET'S TALK GAMES</small></div>
    </aside>
</section>
<?php include __DIR__ . "/includes/layout-end.php"; ?>
