<?php
require_once __DIR__ . '/../src/bootstrap.php';
try { $content = site_content(); }
catch (Throwable $e) { http_response_code(503); $content = []; }
$heroTitle = $content['hero_title'] ?? 'Membangun masa depan dengan inovasi dan integritas.';
$heroDesc = $content['hero_description'] ?? 'Kami hadir sebagai mitra bertumbuh yang mengutamakan kualitas, kolaborasi, dan dampak nyata bagi masyarakat.';
$aboutTitle = $content['about_title'] ?? 'Tempat gagasan tumbuh menjadi solusi.';
$aboutDesc = $content['about_description'] ?? 'COBA adalah identitas institusi yang berorientasi pada kemajuan.';
$contactEmail = $content['contact_email'] ?? 'halo@coba.id';
$success = flash();
?><!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#101d35">
<meta name="description" content="<?= e($heroDesc) ?>">
<title>COBA — Profil Institusi</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/styles.css"></head><body>
<header class="site-header" id="top"><nav class="nav container" aria-label="Navigasi utama">
<a class="brand" href="#top"><span class="brand-mark">C</span><span>COBA<span class="brand-dot">.</span></span></a>
<button class="menu-toggle" aria-label="Buka menu" aria-expanded="false"><span></span><span></span></button>
<div class="nav-links"><a href="#tentang">Tentang</a><a href="#layanan">Layanan</a><a href="#keunggulan">Keunggulan</a><a href="#kontak" class="nav-cta">Hubungi Kami <span>↗</span></a></div>
</nav></header>
<main>
<section class="hero"><div class="hero-glow"></div><div class="container hero-grid"><div class="hero-copy">
<div class="eyebrow light"><span class="eyebrow-line"></span> PROFIL INSTITUSI</div>
<h1><?= e($heroTitle) ?></h1><p class="hero-lead"><?= e($heroDesc) ?></p>
<div class="hero-actions"><a class="button button-gold" href="#tentang">Jelajahi Profil <span>↗</span></a><a class="text-link light-link" href="#kontak">Hubungi kami <span>→</span></a></div>
<div class="hero-note"><span class="note-rule"></span><span>BERGERAK BERSAMA, MEMBERI MAKNA</span></div></div>
<div class="hero-visual"><div class="visual-frame"><div class="visual-top"><span>COBA / EST. 2026</span><span>01 — 04</span></div><div class="architecture"><div class="arch-sun"></div><div class="arch-building building-back"></div><div class="arch-building building-front"><i></i><i></i><i></i><i></i></div><div class="arch-ground"></div></div><div class="visual-caption"><span>VISION<br><b>FORWARD</b></span><span class="caption-index">01</span></div></div><div class="floating-stamp"><span>QUALITY</span><b>✳</b><span>INNOVATION</span></div></div></div>
<div class="hero-bottom container"><span>01 / PROFIL</span><span>SCROLL UNTUK MENJELAJAHI <b>↓</b></span><span>BANDUNG · INDONESIA</span></div></section>
<section class="intro section-pad" id="tentang"><div class="container intro-grid"><div><div class="eyebrow"><span class="eyebrow-line"></span> TENTANG KAMI</div><p class="section-kicker">Lebih dari sekadar institusi.</p></div><div class="intro-content"><h2><?= e($aboutTitle) ?></h2><p class="body-copy"><?= e($aboutDesc) ?></p><a class="underlined-link" href="#keunggulan">Kenali nilai kami <span>↗</span></a></div></div></section>
<section class="stats-band"><div class="container stats-grid"><div class="stat-intro">BERPEGANG PADA<br><b>HAL YANG PENTING</b></div><div class="stat"><strong>01</strong><span>Integritas dalam<br>setiap langkah</span></div><div class="stat"><strong>02</strong><span>Inovasi yang<br>berkelanjutan</span></div><div class="stat"><strong>03</strong><span>Kolaborasi yang<br>bermakna</span></div></div></section>
<section class="services section-pad" id="layanan"><div class="container"><div class="section-heading"><div><div class="eyebrow"><span class="eyebrow-line"></span> APA YANG KAMI LAKUKAN</div><h2>Layanan yang dirancang<br>untuk <em>bertumbuh.</em></h2></div><p class="body-copy heading-copy">Pendekatan terpadu untuk mendukung kebutuhan, potensi, dan tujuan setiap mitra.</p></div>
<div class="service-grid"><article class="service-card"><span class="card-number">01 /</span><div class="service-icon">↗</div><h3>Konsultasi &amp; Solusi</h3><p>Pendampingan dan solusi yang disusun berdasarkan kebutuhan serta tujuan yang jelas.</p><a href="#kontak">↗</a></article>
<article class="service-card featured"><span class="card-number">02 /</span><div class="service-icon">✳</div><h3>Pengembangan</h3><p>Mendorong kapasitas, kompetensi, dan potensi melalui pendekatan yang terarah.</p><a href="#kontak">↗</a></article>
<article class="service-card"><span class="card-number">03 /</span><div class="service-icon">⌘</div><h3>Kolaborasi</h3><p>Membangun kemitraan strategis untuk menciptakan dampak yang lebih luas.</p><a href="#kontak">↗</a></article></div></div></section>
<section class="values section-pad" id="keunggulan"><div class="container values-grid"><div class="values-visual"><div class="values-orbit orbit-one"></div><div class="values-orbit orbit-two"></div><div class="values-center">C<span>.</span></div><span class="orbit-label label-a">PURPOSE</span><span class="orbit-label label-b">PEOPLE</span><span class="orbit-label label-c">PROGRESS</span></div><div class="values-copy"><div class="eyebrow light"><span class="eyebrow-line"></span> NILAI KAMI</div><h2>Prinsip kuat.<br><em>Langkah nyata.</em></h2><p>Kepercayaan dibangun melalui konsistensi. Karena itu, setiap langkah kami berpijak pada nilai yang menjadi komitmen bersama.</p><div class="value-list"><div><b>01</b><span><strong>Profesional</strong><small>Bekerja dengan standar dan tanggung jawab.</small></span><i>↗</i></div><div><b>02</b><span><strong>Adaptif</strong><small>Terbuka pada perubahan dan pembelajaran.</small></span><i>↗</i></div><div><b>03</b><span><strong>Kolaboratif</strong><small>Menghargai perspektif dan kekuatan bersama.</small></span><i>↗</i></div></div></div></div></section>
<section class="contact section-pad" id="kontak"><div class="container contact-inner"><div class="eyebrow"><span class="eyebrow-line"></span> MULAI BERKOLABORASI</div><h2>Mari wujudkan<br>sesuatu yang <em>berarti.</em></h2><p>Kami terbuka untuk percakapan, pertanyaan, dan peluang kerja sama.</p>
<?php if ($success): ?><p class="notice"><?= e($success) ?></p><?php endif; ?>
<form class="contact-form" method="post" action="/contact.php"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><div class="form-row"><label>Nama<input name="name" maxlength="120" required></label><label>Email<input type="email" name="email" maxlength="190" required></label></div><label>Subjek<input name="subject" maxlength="180" required></label><label>Pesan<textarea name="message" rows="5" maxlength="5000" required></textarea></label><button class="button button-dark" type="submit">Kirim Pesan <span>↗</span></button></form>
<p class="contact-email">Atau email langsung: <a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a></p></div></section>
</main><footer class="footer"><div class="container footer-main"><a class="brand footer-brand" href="#top"><span class="brand-mark">C</span><span>COBA<span class="brand-dot">.</span></span></a><p>Bergerak bersama,<br>memberi makna.</p><div class="footer-links"><a href="#tentang">Tentang</a><a href="#layanan">Layanan</a><a href="#kontak">Kontak</a><a href="/admin/login.php">Administrator</a></div></div><div class="container footer-bottom"><span>© <?= date('Y') ?> COBA. All rights reserved.</span><span>MADE WITH PURPOSE · BANDUNG, INDONESIA</span><a href="#top">KEMBALI KE ATAS ↑</a></div></footer><script src="/script.js"></script></body></html>
