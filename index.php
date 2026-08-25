<?php
// VogueGarment - Main Landing Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VogueGarment — Haute Couture, Silk Draping & Paris Runway Craftsmanship</title>
  <meta name="description" content="VogueGarment explores Parisian haute couture draping, Lesage hand embroidery, sculptural boning corsetry, Chantilly French lace, and red carpet eveningwear.">
  
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-0LY0HY7L01"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-0LY0HY7L01');
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="css/style.css">
  <style>
    .active-couture {
      background: var(--accent-magenta) !important;
      color: #ffffff !important;
      border-color: var(--accent-magenta) !important;
      font-weight: 800 !important;
    }
  </style>
</head>
<body>

  <!-- Navigation Header -->
  <header class="navbar">
    <div class="container nav-container">
      <a href="index.php" class="brand-logo">Vogue<span>Garment</span></a>
      <button class="mobile-toggle" aria-label="Toggle navigation">☰</button>
      <ul class="nav-links">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="blog.html">Fashion Journal</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="privacy-policy.html">Privacy</a></li>
      </ul>
    </div>
  </header>

  <!-- SECTION 1: Hero Header -->
  <section class="hero-section" id="hero">
    <div class="container">
      <div class="hero-content">
        <span class="hero-badge">Haute Couture & Paris Atelier Craftsmanship</span>
        <h1 class="hero-title">Haute Couture Draping & Runway Elegance</h1>
        <p class="hero-desc">Discover Parisian silk organza draping, Lesage hand-beaded embroidery, sculptural boned corsetry, and red carpet eveningwear tailoring.</p>
        <div class="hero-btns">
          <a href="blog.html" class="btn btn-magenta">Explore Couture Essays</a>
          <a href="about.html" class="btn btn-outline-dark" style="color: #fff; border-color: #fff;">Fashion Atelier</a>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 2: Haute Couture Craftsmanship & Draping Pillars Grid -->
  <section class="section" id="craft-pillars">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Atelier Standards</span>
        <h2 class="section-title">The Four Pillars of Haute Couture Artistry</h2>
      </div>
      <div class="grid-4">
        <div class="couture-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem;">✨</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-magenta); margin-bottom: 0.75rem;">Parisian Draping</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Sculpting fluid silk organza and gazar directly onto dressmaker mannequins without flat patterns.</p>
        </div>
        <div class="couture-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.5rem;">💎</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-magenta); margin-bottom: 0.75rem;">Lesage Beading</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Hand-sewn Luneville hook embroidery incorporating Swarovski crystals, pearls, and metallic threads.</p>
        </div>
        <div class="couture-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.75rem;">👗</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-magenta); margin-bottom: 0.75rem;">Corsetry Architecture</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Internal spiral steel boning, silk waist tapes, and hourglass waist cinching construction.</p>
        </div>
        <div class="couture-card">
          <span style="font-size: 2.5rem; display: block; margin-bottom: 0.75rem;">🏛️</span>
          <h3 style="font-size: 1.3rem; color: var(--accent-magenta); margin-bottom: 0.75rem;">Chambre Syndicale</h3>
          <p style="color: var(--text-secondary); font-size: 0.95rem;">Strict adherence to official French haute couture regulations and handmade sample garments.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 3: Interactive Haute Couture Draping & Gown Silhouette Explorer -->
  <section class="section" id="couture-explorer" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Silhouette Explorer</span>
        <h2 class="section-title">The Haute Couture Draping & Gown Explorer</h2>
      </div>
      <div style="max-width: 800px; margin: 0 auto; text-align: center;">
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Select a haute couture gown specification to inspect its hand-sewn hours, textile weight, and runway score:</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 1.5rem;">
          <button class="btn btn-outline-dark couture-btn active-couture" data-couture="Grand Ballgown in Silk Duchesse Satin" data-desc="Sculpted with 45 meters of heavy silk duchesse satin, boned bodice, and hand-pleated Cathedral train." data-score="9.9/10 Runway Majesty">Grand Satin Ballgown</button>
          <button class="btn btn-outline-dark couture-btn" data-couture="Lesage Pearl Embroidered Illusion Gown" data-desc="350 hours of hand Luneville hook beading with seed pearls and micro-bugle beads over French tulle." data-score="9.8/10 Lesage Perfection">Lesage Beaded Gown</button>
          <button class="btn btn-outline-dark couture-btn" data-couture="Bias-Cut Silk Crepe Evening Sheath" data-desc="Fluid Madeleine Vionnet 45-degree bias draping clinging naturally to body contours without zips." data-score="9.9/10 Fluid Elegance">Bias-Cut Silk Sheath</button>
          <button class="btn btn-outline-dark couture-btn" data-couture="French Chantilly Lace Bridal Gown" data-desc="Hand-appliquéd Chantilly lace motifs over silk organza with scalloped train and horsehair hem." data-score="9.7/10 Bridal Heirloom">Chantilly Lace Gown</button>
        </div>
        <div id="couture-detail">
          <div class="couture-card" style="border-left: 4px solid var(--accent-magenta);">
            <h3 style="color: var(--accent-magenta); font-size: 1.5rem; margin-bottom: 0.5rem;">Grand Ballgown in Silk Duchesse Satin Specification</h3>
            <p style="color: var(--text-secondary); margin-bottom: 1rem;">Sculpted with 45 meters of heavy silk duchesse satin, boned bodice, and hand-pleated Cathedral train.</p>
            <strong style="color: var(--accent-gold); font-size: 0.95rem;">Empirical Haute Couture Benchmark: 9.9/10 Runway Majesty</strong>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 4: Silk Organza & French Lace Embroidery Spotlight -->
  <section class="section" id="silk-spotlight">
    <div class="container">
      <div class="grid-2">
        <div>
          <span class="section-subtitle" style="display:block; text-align:left;">Garment Physics</span>
          <h2 class="section-title" style="text-align:left; margin-bottom: 1.5rem;">Textile Drape & Muslin Toile Prototyping</h2>
          <p style="color: var(--text-secondary); margin-bottom: 1.25rem; line-height: 1.8;">
            Mass apparel uses standardized flat paper patterns. At VogueGarment, we analyze 3D muslin toile fitting prototypes, spiral steel boning channels, and hand-rolled silk hems.
          </p>
          <ul style="list-style: none; color: var(--text-secondary); margin-bottom: 2rem;">
            <li style="margin-bottom: 0.75rem;">✨ <strong style="color:var(--text-primary);">3D Muslin Toile Prototyping:</strong> Fitting cotton canvas to client body proportions before cutting precious silk.</li>
            <li style="margin-bottom: 0.75rem;">💎 <strong style="color:var(--text-primary);">Hand Luneville Embroidery:</strong> Working from the underside of tamboured fabric frames for precise seed bead placement.</li>
            <li style="margin-bottom: 0.75rem;">👗 <strong style="color:var(--text-primary);">Horsehair Braid Hems:</strong> Stitching 4-inch horsehair braid inside gown skirts to maintain floating bell volume.</li>
          </ul>
          <a href="about.html" class="btn btn-magenta">Our Couture Manifesto</a>
        </div>
        <div>
          <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80" alt="Haute Couture Gown Display" style="border-radius: 10px; border: 1px solid var(--border-color); box-shadow: 0 20px 40px rgba(0,0,0,0.6);">
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 5: Interactive Couture Gown Matcher & Runway Diagnostic Quiz -->
  <section class="section" id="gown-quiz" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Gown Diagnostic</span>
        <h2 class="section-title">Red Carpet Gown Matcher Quiz</h2>
      </div>
      <div class="couture-card" style="max-width: 750px; margin: 0 auto;">
        <h3 style="color: var(--accent-magenta); margin-bottom: 1rem;">What Is Your Desired Gala or Red Carpet Silhouette?</h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
          <button class="couture-quiz-btn btn btn-outline-dark" style="text-align:left; justify-content:flex-start;" data-rec="Lesage Pearl Embroidered Illusion Gown with Cathedral Train & Corsetry.">
            A. Royal Gala Night, Need Hand-Beaded Lesage Crystals & Dramatic Cathedral Train
          </button>
          <button class="couture-quiz-btn btn btn-outline-dark" style="text-align:left; justify-content:flex-start;" data-rec="Fluid 45-Degree Bias-Cut Silk Crepe Evening Sheath with Open Back.">
            B. Red Carpet Premiere, Prefer Hollywood Glamour Fluid Bias-Cut Silk Crepe Sheath
          </button>
          <button class="couture-quiz-btn btn btn-outline-dark" style="text-align:left; justify-content:flex-start;" data-rec="Architectural Pleated Silk Organza Ballgown with Horsehair Braided Skirt.">
            C. Opera Season Opening, Want Sculptural Architectural Organza Pleats & High Volume
          </button>
        </div>
        <div id="couture-quiz-result"></div>
      </div>
    </div>
  </section>

  <!-- SECTION 6: Hand Embroidery Hours & Runway Gowns Crafted Performance Metrics Counter -->
  <section class="section" id="metrics">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Laboratory Benchmarks</span>
        <h2 class="section-title">Vogue Garment Research Metrics</h2>
      </div>
      <div class="grid-4">
        <div class="couture-card" style="text-align: center;">
          <h3 class="metric-number text-magenta" data-target="12" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Masterclass Essays</p>
        </div>
        <div class="couture-card" style="text-align: center;">
          <h3 class="metric-number text-magenta" data-target="350" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Beading Hours Per Gown</p>
        </div>
        <div class="couture-card" style="text-align: center;">
          <h3 class="metric-number text-magenta" data-target="45" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Meters Silk Per Gown</p>
        </div>
        <div class="couture-card" style="text-align: center;">
          <h3 class="metric-number text-magenta" data-target="1500" style="font-size: 3rem; margin-bottom: 0.5rem;">0</h3>
          <p style="color: var(--text-secondary); text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">Words Per Essay</p>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 7: Paris Atelier Directors & Vogue Stylists Testimonials -->
  <section class="section" id="testimonials" style="background: var(--bg-secondary);">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Haute Couture Acclaim</span>
        <h2 class="section-title">Endorsements From Paris Atelier Directors & Red Carpet Stylists</h2>
      </div>
      <div class="grid-3">
        <div class="couture-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "VogueGarment provides unparalleled research on Parisian silk organza draping, Lesage beadwork, and internal boning corsetry."
          </p>
          <strong style="color: var(--accent-magenta); display: block;">— Madame Vivienne Laurent</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Haute Couture Atelier Directrice, Paris</span>
        </div>
        <div class="couture-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "Their analysis of bias-cut silk crepe eveningwear, French Chantilly lace appliqués, and red carpet fitting is definitive."
          </p>
          <strong style="color: var(--accent-magenta); display: block;">— Sebastian Vance</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Celebrity Red Carpet Stylist, Los Angeles</span>
        </div>
        <div class="couture-card">
          <p style="color: var(--text-secondary); font-style: italic; margin-bottom: 1.5rem;">
            "The leading digital journal for textile museum preservation, muslin toile prototyping, and haute couture runway heritage."
          </p>
          <strong style="color: var(--accent-magenta); display: block;">— Genevieve St. Clair</strong>
          <span style="color: var(--text-muted); font-size: 0.85rem;">Fashion Curator & Textile Historian</span>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION 8: Recent Couture Dispatches & Article Grid + VIP Newsletter & Unified Footer -->
  <section class="section" id="journal-dispatches">
    <div class="container">
      <div class="section-title-wrap">
        <span class="section-subtitle">Couture Dispatches</span>
        <h2 class="section-title">Latest High-Fashion Essays</h2>
      </div>
      <div class="grid-3" style="margin-bottom: 4rem;">
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=80" alt="Parisian Draping">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Parisian Draping</span>
            <div class="blog-date">August 24, 2026</div>
            <h3 class="blog-title"><a href="blog/the-art-of-parisian-haute-couture-draping-silk-organza-and-crepe.html">The Art of Parisian Haute Couture Draping</a></h3>
            <p class="blog-excerpt">Silk organza, gazar, and 3D dressmaker mannequin sculpting.</p>
            <a href="blog/the-art-of-parisian-haute-couture-draping-silk-organza-and-crepe.html" class="read-more">Read Essay →</a>
          </div>
        </div>
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=80" alt="Lesage Beading">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Lesage Embroidery</span>
            <div class="blog-date">August 20, 2026</div>
            <h3 class="blog-title"><a href="blog/hand-embroidery-and-beading-lesage-techniques-in-luxury-gowns.html">Lesage Beading & Hand Embroidery</a></h3>
            <p class="blog-excerpt">Luneville hook embroidery, Swarovski crystals, and 350-hour labor.</p>
            <a href="blog/hand-embroidery-and-beading-lesage-techniques-in-luxury-gowns.html" class="read-more">Read Essay →</a>
          </div>
        </div>
        <div class="blog-card">
          <div class="blog-img-wrap">
            <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=800&q=80" alt="Sculptural Corsetry">
          </div>
          <div class="blog-content">
            <span class="blog-tag">Corsetry Architecture</span>
            <div class="blog-date">August 15, 2026</div>
            <h3 class="blog-title"><a href="blog/sculptural-corsetry-and-boning-architecture-in-eveningwear.html">Sculptural Corsetry & Boning Architecture</a></h3>
            <p class="blog-excerpt">Spiral steel boning channels, silk waist tapes, and hourglass support.</p>
            <a href="blog/sculptural-corsetry-and-boning-architecture-in-eveningwear.html" class="read-more">Read Essay →</a>
          </div>
        </div>
      </div>

      <!-- Newsletter Dispatch Container -->
      <div class="couture-card" style="text-align: center; max-width: 800px; margin: 0 auto; background: var(--bg-secondary); border-color: var(--accent-magenta);">
        <span class="section-subtitle">Couture Dispatch</span>
        <h2 class="section-title" style="margin-bottom: 1rem; font-size: 2.2rem;">Subscribe to The Vogue Garment Gazette</h2>
        <p style="color: var(--text-secondary); margin-bottom: 2rem;">Receive bi-weekly analyses of haute couture draping, Paris runway trends, and textile embroidery.</p>
        <form onsubmit="event.preventDefault(); alert('Thank you for subscribing to VogueGarment Gazette.');" style="display: flex; gap: 1rem; max-width: 550px; margin: 0 auto; flex-wrap: wrap;">
          <input type="email" placeholder="Enter your email address" required style="flex: 1; min-width: 250px; padding: 0.85rem 1.25rem; background: var(--bg-primary); border: 1px solid var(--border-color); color: var(--text-primary); border-radius: 6px;">
          <button type="submit" class="btn btn-magenta">Subscribe</button>
        </form>
      </div>

    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-col">
          <a href="index.php" class="brand-logo" style="margin-bottom: 1rem; color: #fff;">Vogue<span>Garment</span></a>
          <p>VogueGarment is a premier editorial platform dedicated to haute couture, Parisian silk organza draping, Lesage hand embroidery, and red carpet eveningwear.</p>
          <p style="margin-top: 1rem; color: var(--accent-magenta);">
            📍 181 Mercer Street, New York, NY 10012, United States<br>
            📞 +1-888-777-5845
          </p>
        </div>
        <div class="footer-col">
          <h4>Navigation</h4>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="blog.html">Fashion Journal</a></li>
            <li><a href="contact.html">Contact Us</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Legal Policies</h4>
          <ul>
            <li><a href="privacy-policy.html">Privacy Policy</a></li>
            <li><a href="cookies.html">Cookie Policy</a></li>
            <li><a href="disclaimer.html">Disclaimer</a></li>
            <li><a href="terms.html">Terms of Use</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Couture Focus</h4>
          <p>Deconstructing Parisian silk organza draping, Lesage hand embroidery, sculptural boning corsetry, Chantilly French lace, and red carpet eveningwear globally.</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 VogueGarment. All rights reserved. Registered Official Headquarters.</p>
        <p>Designed for Haute Couture Artistry.</p>
      </div>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
