<?php get_header(); ?>

<header>
  <div class="nav-container">
    <div class="logo">MyOnePage</div>
    <nav>
      <ul>
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">O nás</a></li>
        <li><a href="#services">Služby</a></li>
      </ul>
    </nav>
    <div class="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
</header>

<main>
  <section id="hero" class="hero">
    <h1>Vítejte na naší stránce</h1>
    <p>Moderní WordPress one-pager připravený na všechna zařízení.</p>
  </section>

  <section id="about" class="about">
    <h2>O nás</h2>
    <p>Jsme kreativní tým, který vytváří moderní weby s důrazem na jednoduchost a výkon. 
    Naše řešení jsou responzivní, rychlá a snadno spravovatelná přímo ve WordPressu.</p>
  </section>

  <section id="services" class="services">
    <h2>Naše služby</h2>
    <div class="service-card">
      <h3>Webdesign</h3>
      <p>Tvoříme estetické a efektivní weby, které osloví vaše zákazníky.</p>
    </div>
    <div class="service-card">
      <h3>SEO optimalizace</h3>
      <p>Zajistíme, aby vás bylo vidět — ve vyhledávačích i na sociálních sítích.</p>
    </div>
    <div class="service-card">
      <h3>Správa obsahu</h3>
      <p>Jednoduchá editace obsahu díky přehlednému WordPress rozhraní.</p>
    </div>
  </section>
</main>

<?php get_footer(); ?>
