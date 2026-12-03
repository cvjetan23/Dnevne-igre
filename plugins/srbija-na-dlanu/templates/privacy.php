<?php
defined('ABSPATH') || exit;

$retention = (int) SND_Settings::get('retention_days');
?>
<article class="snd-privacy" aria-labelledby="snd-privacy-title">
    <h1 id="snd-privacy-title">Politika privatnosti</h1>
    <?php if (class_exists('DI_Accounts') && !dnevne_igrice_is_legacy_site() && get_privacy_policy_url()) : ?>
        <p>Za ovu igru i zajednički nalog važi <a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Politika privatnosti sajta Dnevne igre</a>, koja obuhvata Google prijavu, rang-liste, istoriju i omiljene igre.</p>
    <?php endif; ?>
    <p>Ova politika opisuje kako Đorđe Cvjetan obrađuje podatke pri korišćenju igre Srbija na dlanu na sajtu dnevneigre.rs.</p>

    <h2>Partije i rezultati</h2>
    <p>Za igranje je dovoljan pregledač. Server privremeno čuva pokušaje i odgovore do tri dana za goste i do 30 dana za prijavljene igrače. Čuvanje partije obnavlja rok.</p>
    <p>Za prijavu koristimo korisničko ime ili adresu e-pošte. Adresa služi i za obnovu lozinke. Na nalogu se čuvaju lični rezultati i napredak između uređaja.</p>

    <p>Na javnoj rang listi prikazuju se nadimak, zbir poena, broj partija i prosek. U podešavanjima naloga možeš da promeniš nadimak i sakriješ svoje rezultate sa liste.</p>

    <h2>Google prijava</h2>
    <p>Google prijava je opciona. Za povezivanje sa nalogom čuvamo potvrđenu adresu e-pošte i jedinstveni Google identifikator. Ne dobijamo tvoju Google lozinku i ne čuvamo Google token za prijavu. Na ekranu prijave učitava se Google Identity Services, a za zaštitu pokušaja koristi se kratkotrajan kolačić do deset minuta. Možeš koristiti i prijavu lozinkom. Google obradu podataka opisuje u <a href="https://policies.google.com/privacy">svojoj politici privatnosti</a>.</p>

    <h2>Kolačići i lokalni podaci</h2>
    <p>Kolačići pamte prijavu, jezik i temu. Nasumična oznaka pregledača pomaže u zaštiti od previše uzastopnih zahteva i povezivanju aktivnosti gosta. Pregledač lokalno čuva podešavanja, oznake partija i rezultate. Te podatke možeš da obrišeš u podešavanjima pregledača, čime možeš izgubiti lokalni napredak.</p>

    <h2>Analitika i zaštita sajta</h2>
    <?php if (SND_Settings::get('analytics_enabled')) : ?>
        <p>Za praćenje rada igre i otkrivanje grešaka, interna analitika može beležiti posete, vrstu uređaja, jezik, temu, izvor posete, tok partije, pokušaje i rezultate. Prijavljene aktivnosti mogu biti povezane sa nalogom, a aktivnosti gosta sa pseudonimnom oznakom pregledača.</p>
        <?php if ($retention) : ?>
            <p><?php echo esc_html(SND_I18n::t('Zapisi interne analitike automatski se brišu nakon {count} dana.', array('count' => SND_I18n::number($retention)))); ?></p>
        <?php endif; ?>
    <?php endif; ?>
    <p>Na sajtu dnevneigre.rs koristi se i Google Analytics za statistiku posećenosti. Google Analytics može koristiti kolačiće i obrađivati tehničke podatke o poseti.</p>
    <p><a href="https://policies.google.com/technologies/partner-sites?hl=<?php echo esc_attr(SND_I18n::lang()); ?>">Kako Google koristi podatke sa sajtova koji koriste njegove usluge</a></p>
    <p>Hosting može beležiti IP adresu, vreme i adresu zahteva radi rada i zaštite sajta. Za ograničavanje prekomernih zahteva igra privremeno koristi oznaku izvedenu iz IP adrese. Kada otvoriš spoljni izvor ili podeliš rezultat preko druge usluge, primenjuju se pravila privatnosti te usluge.</p>

    <h2>Pristup podacima i kontakt</h2>
    <p>Javi se ako želiš pristup podacima, kopiju, ispravku, brisanje ili da uložiš prigovor. Radi zaštite naloga možemo tražiti potvrdu da kontrolišeš adresu e-pošte povezanu sa nalogom.</p>
    <p><a href="mailto:djordjecvjetan@gmail.com">djordjecvjetan@gmail.com</a></p>
</article>
