<?php
/**
 * Startseite, aus dem Website-Entwurf v1.3 (Blau).
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="top">
  <!-- Intro: Schriftzug, dann zieht das Bild auf -->
  <section class="hero" id="hero">
    <div class="hero-img" id="heroImg"><img src="<?php echo kr_img( 'hero.webp' ); ?>" alt="Der Ring in der Weyerstraße, ein Boxer sitzt in der Ecke"></div>
    <div class="wordmark"><div class="h1like" id="wordmark" role="img" aria-label="Kurze Rippe, Kult Box Club aus Köln"><span class="row">Kurze</span><span class="row">Rippe</span></div><div class="wm2" id="wordmark2" aria-hidden="true"><span class="row">Kult</span><span class="row">Box Club</span><span class="row">aus Köln</span></div></div>
    <div class="hero-foot" id="heroFoot">
      <div class="wrap">
        <div class="txt"><h1 class="hero-h1">Boxclub in Köln</h1><p>Kölns Kultboxclub mit Old-School-Vibe. Echtes Boxen von Leuten, die selbst im Ring standen. Für jeden, der reinkommt.</p></div>
        <div class="cta">
          <a class="btn" href="#probetraining">14 Tage gratis testen <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
          <a class="btn ghost" href="#kursplan">Kursplan ansehen</a>
        </div>
      </div>
    </div>
    <span class="hero-hint" id="heroHint" aria-hidden="true">Scrollen</span>
    <div class="scroll-hint" aria-hidden="true"></div>
  </section>
  <script>if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('js')}</script>

  <div class="ticker" aria-hidden="true"><div class="ticker-track">
    <span>14 Tage Probetraining gratis</span><span><?php echo esc_html( kr_opt( 'kr_price_standard' ) ); ?> € im Monat</span><span>2 Standorte in Köln</span><span>6 Tage die Woche</span><span>Keine Anmeldegebühr</span><span>Kids ab ca. 6 Jahren</span>
    <span>14 Tage Probetraining gratis</span><span><?php echo esc_html( kr_opt( 'kr_price_standard' ) ); ?> € im Monat</span><span>2 Standorte in Köln</span><span>6 Tage die Woche</span><span>Keine Anmeldegebühr</span><span>Kids ab ca. 6 Jahren</span>
  </div></div>

  <section class="statement pad">
    <div class="wrap">
      <p id="statement"><span class="ln">Authentisch.</span> <span class="ln">Hier lernst du richtig boxen.</span> <span class="ln">Egal, ob du jung oder alt bist,</span> <span class="ln blue">Jeder ist willkommen.</span></p>
      <div class="sub">
        <span class="eyebrow values">Fitness · Technik · Kondition · Spaß · Respekt</span>
      </div>
    </div>
  </section>

  <!-- Kurse -->
  <section class="pad" id="kurse" style="padding-top:0">
    <div class="wrap">
      <div class="head-row">
        <div><span class="eyebrow">Unsere Kurse</span><h2>Für jedes Level</h2></div>
        <p class="lead">Alle Kurse sind Drop-in: Du steigst ein, wann du willst. Jede Einheit dauert 90 Minuten und läuft mit Trainer in der Gruppe. Der Unterschied liegt im Trainer, jeder hat seinen eigenen Stil.</p>
      </div>
      <div class="courses">
        <a class="course reveal" href="#kursplan"><img src="<?php echo kr_img( 'shadow.webp' ); ?>" alt="" loading="lazy"><div class="body"><span class="tag red">Neu hier?</span><h3>Anfänger&shy;training</h3><p>Für alle, die noch nie geboxt haben. Macht den Einstieg in die normalen Gruppen leichter.</p><span class="when">Mi 19:00 und Sa 13:30 · Barbarossaplatz</span></div></a>
        <a class="course reveal" href="#kursplan"><img src="<?php echo kr_img( 'gym.webp' ); ?>" alt="" loading="lazy"><div class="body"><span class="tag">Alle Level</span><h3>Boxtraining Open Level</h3><p>Aufwärmen, Sandsack, Partnerübungen, freiwilliges Sparring, zum Schluss Bauch und Kraft.</p><span class="when">Mo bis Sa · beide Standorte</span></div></a>
        <a class="course reveal" href="#kursplan"><img src="<?php echo kr_img( 'fight.webp' ); ?>" alt="" loading="lazy"><div class="body"><span class="tag">Fortgeschritten</span><h3>Advanced &amp; Wettkampf</h3><p>Für alle mit soliden Kenntnissen oder Wettkampfambitionen im olympischen Boxen (DBV).</p><span class="when">Fr 18:00, Sa 11:30 · Di 18:30 Ebertplatz</span></div></a>
        <a class="course reveal" href="#kursplan"><img src="<?php echo kr_img( 'kids.webp' ); ?>" alt="" loading="lazy"><div class="body"><span class="tag">6 bis 12 Jahre</span><h3>Kinder&shy;boxen</h3><p>Spielerisch Koordination, Beweglichkeit und Respekt lernen. Mit Rene, unserem dienstältesten Trainer.</p><span class="when">Dienstag 17:00 · Barbarossaplatz</span></div></a>
        <a class="course reveal" href="#kursplan"><img src="<?php echo kr_img( 'ropes.webp' ); ?>" alt="" loading="lazy"><div class="body"><span class="tag">Kraftausdauer</span><h3>Fitness&shy;boxen</h3><p>Bilals Training bringt dich richtig ins Schwitzen. Explosive Kraft trifft maximale Ausdauer.</p><span class="when">Samstag 11:00 · Ebertplatz</span></div></a>
        <a class="course plain reveal" href="#kontakt"><span class="big" aria-hidden="true">1:1</span><div class="body"><span class="tag">Einzeltraining</span><h3>Personal Training</h3><p>Training genau nach deinen Zielen. Schreib uns, wir finden den passenden Trainer.</p><span class="when">Auf Anfrage</span></div></a>
      </div>
    </div>
  </section>

  <!-- Gestapelte Kapitel -->
  <div class="stack" id="ueber-uns">
    <section class="chapter">
      <img src="<?php echo kr_img( 'hero.webp' ); ?>" alt="" loading="lazy">
      <div class="wrap">
        <span class="num">Familiensache</span>
        <h2>40 Jahre Boxsport</h2>
        <p class="lead">Unser Gründer ist seit rund 40 Jahren im Boxsport und hatte schon mehrere Boxstudios. Heute führt er die Kurze Rippe gemeinsam mit seiner Tochter. Zwei Generationen, ein Club.</p>
      </div>
    </section>
    <section class="chapter">
      <img src="<?php echo kr_img( 'hands.webp' ); ?>" alt="" loading="lazy">
      <div class="wrap">
        <span class="num">Echtes Boxen</span>
        <h2>Trainer, die im Ring standen</h2>
        <p class="lead">Keine Fitnesstrainer mit Handschuhen. Unsere neun Trainer haben selbst gekämpft oder kämpfen noch. Du lernst die richtige Technik von Anfang an.</p>
        <div class="facts">
          <div><b>9</b><span>Trainer</span></div>
          <div><b>130+</b><span>Kämpfe allein von Alex</span></div>
          <div><b>2×</b><span>WM-Teilnahme</span></div>
        </div>
      </div>
    </section>
    <section class="chapter">
      <img src="<?php echo kr_img( 'fight.webp' ); ?>" alt="" loading="lazy">
      <div class="wrap">
        <span class="num">Ring frei</span>
        <h2>Vom Hobby bis zum Titel</h2>
        <p class="lead">Die meisten kommen zum Fitwerden. Wer mehr will, kämpft für uns im Verband. Unsere Leute holten zuletzt NRW-Titel im Superschwergewicht, in der U19 und U23 sowie die Mittelrheinmeisterschaft.</p>
      </div>
    </section>
  </div>

  <!-- Probetraining -->
  <section class="trial pad" id="probetraining">
    <div class="wrap">
      <div class="head-row" style="margin-bottom:0">
        <div><span class="eyebrow">Probetraining</span><h2>14 Tage gratis.<br>Ohne Anmeldung.</h2></div>
        <p class="lead">Komm einfach während der Trainingszeiten vorbei, an beiden Standorten. Unverbindlich, ohne Vertrag. Ausrüstung leihen wir dir für die ganze Probezeit.</p>
      </div>
      <div class="steps">
        <div class="step reveal"><span class="n">1</span><h3>Vorbeikommen</h3><p>Such dir eine Einheit im Kursplan aus. Neu dabei? Dann am besten Mittwoch 19 Uhr oder Samstag 13:30.</p></div>
        <div class="step reveal"><span class="n">2</span><h3>QR-Code scannen</h3><p>Vor Ort registrierst du dich in einer Minute mit deinem Namen. Fertig.</p></div>
        <div class="step reveal"><span class="n">3</span><h3>Handschuhe an</h3><p>Trainiere 14 Tage so oft du willst und lern alle Trainer kennen. Danach entscheidest du.</p></div>
      </div>
      <div class="trial-foot">
        <div class="pack" aria-label="Das bringst du mit"><span>Sportkleidung</span><span>Hallenschuhe</span><span>Handtuch</span><span>Etwas zu trinken</span></div>
        <a class="btn" href="#kursplan">Passende Einheit finden <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      </div>
    </div>
  </section>

  <div class="band" aria-hidden="true">
    <img src="<?php echo kr_img( 'gym.webp' ); ?>" alt="" class="para" loading="lazy">
    <div class="cap"><div class="wrap"><p>Der Kultboxstall am Barbarossaplatz</p></div></div>
  </div>

  <!-- Preise -->
  <section class="pad" id="preise">
    <div class="wrap">
      <div class="head-row" style="margin-bottom:0">
        <div><span class="eyebrow">Mitgliedschaft</span><h2>Kein Schnick&shy;schnack</h2></div>
        <p class="lead">Keine Anmeldegebühr, keine versteckten Kosten, keine lange Laufzeit. Anmelden kannst du dich direkt vor Ort.</p>
      </div>
      <div class="prices">
        <div class="price main reveal">
          <span class="per">Standard · ab ca. 12–13 Jahren</span>
          <div class="amt"><b><?php echo esc_html( kr_opt( 'kr_price_standard' ) ); ?></b><i>€</i></div>
          <span class="per">pro Monat</span>
          <ul><li>Unbegrenzt trainieren, Montag bis Samstag</li><li>Beide Standorte mitten in Köln</li><li>Alle Kurse inklusive, vom Anfänger bis Advanced</li><li>Kündigung jederzeit mit drei Monaten Frist</li></ul>
          <a class="btn light" href="#probetraining" style="justify-self:start">Erst gratis testen</a>
        </div>
        <div class="price reveal">
          <span class="per">Kids · ca. 6–12 Jahre</span>
          <div class="amt"><b><?php echo esc_html( kr_opt( 'kr_price_kids' ) ); ?></b><i>€</i></div>
          <span class="per">pro Monat</span>
          <ul><li>Jeden Dienstag 17:00 in der Weyerstraße</li><li>Spielerisch Koordination und Respekt lernen</li><li>Altersgrenze je nach Entwicklungsstand</li></ul>
          <a class="btn ghost" href="#probetraining" style="justify-self:start">Probetraining fürs Kind</a>
        </div>
      </div>
      <?php if ( kr_opt( 'kr_price_note' ) ) : ?><p class="fine"><?php echo esc_html( kr_opt( 'kr_price_note' ) ); ?></p><?php endif; ?>
    </div>
  </section>

  <!-- Kursplan -->
  <section class="pad" id="kursplan" style="padding-top:0">
    <div class="wrap">
      <div class="plan-top">
        <div style="display:grid;gap:22px"><span class="eyebrow">Kursplan</span><h2>Wann du kommst</h2></div>
        <div class="seg" role="tablist" aria-label="Standort wählen">
          <span class="pill" id="pill" aria-hidden="true"></span>
          <button role="tab" id="tab-city" aria-selected="true" aria-controls="plan-city" data-loc="city">Boxclub Barbarossaplatz</button>
          <button role="tab" id="tab-nord" aria-selected="false" aria-controls="plan-nord" data-loc="nord">Boxclub Ebertplatz</button>
        </div>
      </div>
      <div class="plan-filter" role="group" aria-label="Training wählen">
        <span class="pf-label">Welches Training?</span>
        <button type="button" class="chip" data-type="" aria-pressed="true">Alle</button>
        <button type="button" class="chip beg" data-type="beg" aria-pressed="false">Anfänger</button>
        <button type="button" class="chip all" data-type="all" aria-pressed="false">Alle Level</button>
        <button type="button" class="chip adv" data-type="adv" aria-pressed="false">Advanced &amp; Sparring</button>
        <button type="button" class="chip kid" data-type="kid" aria-pressed="false">Kids</button>
      </div>
      <?php get_template_part( 'parts/plan' ); ?>
      <p class="plan-empty" id="planEmpty" hidden></p>
      <div class="legend"><span>Stand: <?php echo esc_html( kr_plan_stand() ); ?></span></div>
    </div>
  </section>

  <!-- Aktuelles: erscheint, sobald es veröffentlichte Beiträge gibt -->
  <?php $kr_news = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish', 'suppress_filters' => false ) ); ?>
  <?php if ( $kr_news ) : ?>
  <section class="pad news" id="aktuelles" style="padding-top:0">
    <div class="wrap">
      <div class="news-box">
        <div class="news-head">
          <div><span class="eyebrow">Aktuelles</span><h2>Neu im Club</h2></div>
          <a class="btn ghost" href="<?php echo esc_url( kr_news_url() ); ?>">Alle News</a>
        </div>
        <div class="news-grid">
          <?php foreach ( $kr_news as $kr_post ) { kr_news_card( $kr_post ); } ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Trainer -->
  <section class="pad" id="trainer" style="padding-top:0">
    <div class="wrap team-intro">
      <div class="head-row" style="margin-bottom:0">
        <div><span class="eyebrow">Trainerteam</span><h2>Ecke Rot</h2></div>
        <p class="lead">Meister, Ligaboxer, WM-Teilnehmer. Und alle bringen dir den Jab bei. Jeder Trainer hat seinen eigenen Stil, probier sie alle aus.</p>
      </div>
    </div>
    <div class="team" id="team">
      <div class="team-track" id="teamTrack"><?php get_template_part( 'parts/coaches' ); ?></div>
    </div>
  </section>

  <!-- Miete unser Gym -->
  <section class="rent pad" id="gym-mieten">
    <div class="wrap">
      <div class="head-row" style="margin-bottom:0">
        <div><span class="eyebrow">Location</span><h2>Miete unser Gym</h2></div>
        <p class="lead">Echter Ring, rote Sandsäcke, abgeschabte Wände. Außerhalb der Trainingszeiten kannst du die Halle für Drehs, Shootings und Events buchen.</p>
      </div>
      <div class="rent-grid">
        <div class="use feature reveal"><img src="<?php echo kr_img( 'hero.webp' ); ?>" alt="" loading="lazy"><span class="ico">Film &amp; TV</span><h3>Dreh&shy;location</h3><p>Für Film, Fernsehen, Musikvideos und YouTube. Hier drehten schon der WDR, Kollegah und die Knallerfrauen.</p></div>
        <div class="use reveal"><span class="ico">Shooting</span><h3>Fotoshootings</h3><p>Der Ring als Kulisse für Marken und Fotografen, zuletzt für ein Snipes-Shooting.</p></div>
        <div class="use reveal"><span class="ico">Schule</span><h3>Schulklassen &amp; AGs</h3><p>Boxen als Projekttag oder AG, mit Fokus auf Respekt und Fairness.</p></div>
        <div class="use reveal"><span class="ico">Feiern</span><h3>Junggesellen&shy;abschied</h3><p>Einmal richtig in den Ring. Mit Trainer, Handschuhen und viel Spaß.</p></div>
        <div class="use reveal"><span class="ico">Team</span><h3>Firmen-Events</h3><p>Ein Teamtraining, das mehr zusammenschweißt als jeder Workshop.</p></div>
      </div>
      <div class="rent-foot reveal">
        <p>Anfragen per WhatsApp an <strong><?php echo esc_html( kr_opt( 'kr_phone' ) ); ?></strong> oder an <strong><?php echo esc_html( kr_opt( 'kr_email' ) ); ?></strong></p>
        <a class="btn" href="#kontakt">Gym anfragen <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
      </div>
    </div>
  </section>

  <section class="press" aria-label="Hier wurde schon gedreht">
    <div class="wrap label"><span class="eyebrow">Hier wurde schon gedreht</span></div>
    <div class="row" aria-hidden="true"><span>WDR Lokalzeit</span><span>Kollegah</span><span>Loredana</span><span>Knallerfrauen</span><span>Köln 50667</span><span>Y-Titty</span><span>Snipes</span><span>WDR Lokalzeit</span><span>Kollegah</span><span>Loredana</span><span>Knallerfrauen</span><span>Köln 50667</span><span>Y-Titty</span><span>Snipes</span></div>
    <div class="row rev" aria-hidden="true"><span>Filow &amp; Zarbex</span><span>Leeroy</span><span>Agit Kabayel</span><span>Martina Hill</span><span>Rebell Comedy</span><span>Filow &amp; Zarbex</span><span>Leeroy</span><span>Agit Kabayel</span><span>Martina Hill</span><span>Rebell Comedy</span></div>
  </section>

  <!-- Merch -->
  <section class="pad">
    <div class="wrap merch">
      <figure class="reveal"><img src="<?php echo kr_img( 'hoodie.webp' ); ?>" alt="Mitglied im Hoodie im Ring" loading="lazy"><img class="logo" src="<?php echo kr_img( 'logo.png' ); ?>" alt=""></figure>
      <div>
        <span class="eyebrow">Rippe-Gear</span>
        <h2 style="margin-top:22px">Trag den Club</h2>
        <div class="items">
          <div><span>Boxhandschuhe &amp; Bandagen</span><span>mit Logo</span></div>
          <div><span>Hoodies, Shirts, Sportjacken</span><span>mit Logo</span></div>
          <div><span>Springseile &amp; Zahnschutz</span><span>vor Ort</span></div>
        </div>
        <p class="muted" style="margin-bottom:28px">Erhältlich am Tresen in beiden Gyms. Frag einfach deinen Trainer.</p>
        <a class="btn ghost" href="#kontakt">Nach Größen fragen</a>
      </div>
    </div>
  </section>

  <!-- Boxen für Frauen -->
  <section class="pad" id="frauen" style="padding-top:0">
    <div class="wrap women">
      <div>
        <span class="eyebrow">Boxen für Frauen</span>
        <h2 style="margin-top:22px">Frauen boxen hier mit</h2>
        <p class="lead" style="margin-top:24px">Bei der Kurze Rippe trainieren Frauen und Männer gemeinsam. In den meisten Gruppen sind mehrere Frauen dabei, vom ersten Anfängertraining bis zum Wettkampf.</p>
        <div class="points">
          <div>Gemischte Gruppen, kein Extra-Kurs nötig</div>
          <div>Ideal zum Einstieg: Anfängertraining Mi 19:00 und Sa 13:30</div>
          <div>Sparring ist freiwillig</div>
          <div>Ehrlich gesagt: In der Weyerstraße gibt es keine eigene Frauenumkleide. Komm am besten umgezogen oder nutz eine abschließbare Dusche.</div>
        </div>
        <a class="btn" href="#probetraining" style="margin-top:32px">14 Tage gratis testen</a>
      </div>
      <figure class="reveal"><img src="<?php echo kr_img( 'ropes.webp' ); ?>" alt="Training mit dem Springseil im Gym" loading="lazy"></figure>
    </div>
  </section>

  <!-- FAQ -->
  <section class="pad" id="faq" style="padding-top:0">
    <div class="wrap faq">
      <div style="display:grid;gap:22px;align-content:start"><span class="eyebrow">FAQ</span><h2>Gut informiert in die erste Runde</h2></div>
      <div id="faqList"><?php get_template_part( 'parts/faq' ); ?></div>
    </div>
  </section>

  <!-- Standorte & Kontakt -->
  <section class="pad" id="kontakt" style="padding-top:0">
    <div class="wrap">
      <div class="head-row" style="margin-bottom:0">
        <div><span class="eyebrow">Standorte</span><h2>Zweimal mitten in Köln</h2></div>
        <p class="lead">Eine Mitgliedschaft, beide Gyms. Trainiere da, wo es für dich gerade passt.</p>
      </div>
      <div class="spots">
        <div class="spot reveal"><div class="k"><small>Kurze Rippe Boxclub</small>Barbarossa&shy;platz</div><address>Weyerstraße 57<br>50676 Köln, Barbarossaplatz</address><a class="muted" href="https://www.google.com/maps/search/?api=1&amp;query=Kurze+Rippe+Boxclub+Weyerstra%C3%9Fe+57+K%C3%B6ln" target="_blank" rel="noopener">Route planen</a><span class="note">Anfänger- und Kindertraining finden hier statt. Keine separate Frauenumkleide, abschließbare Duschen zum Umziehen.</span></div>
        <div class="spot reveal"><div class="k"><small>Kurze Rippe Boxclub</small>Ebertplatz</div><address>Maybachstraße 171 (Toreinfahrt)<br>50670 Köln</address><a class="muted" href="https://www.google.com/maps/search/?api=1&amp;query=Maybachstra%C3%9Fe+171+50670+K%C3%B6ln" target="_blank" rel="noopener">Route planen</a><span class="note">Früher Worthoff Boxing. Samstags Fitnessboxen mit Bilal.</span></div>
      </div>
      <div class="contact-row reveal">
        <span class="big">Fragen? Schreib uns.</span>
        <div class="lines"><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', kr_opt( 'kr_phone' ) ) ); ?>"><?php echo esc_html( kr_opt( 'kr_phone' ) ); ?> · auch WhatsApp</a><a href="mailto:<?php echo esc_attr( kr_opt( 'kr_email' ) ); ?>"><?php echo esc_html( kr_opt( 'kr_email' ) ); ?></a></div>
      </div>
    </div>
  </section>
</main>
<?php
get_footer();
