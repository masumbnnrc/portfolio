@extends('layout')

@section('title', 'Home')

@section('content')
<style>
/* ---- Home page scoped styles ---- */
.home-page { display:grid; gap: 28px; }
.home-hero {
  display:grid; gap: 20px; padding: 42px;
  border: 1px solid rgba(255,255,255,.08);
  border-radius: 24px; position: relative; overflow: hidden;
  background:
    radial-gradient(900px 500px at 5% -20%, color-mix(in oklab, var(--accent) 18%, transparent), transparent),
    linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.02));
}
.home-hero:after{
  content:""; position:absolute; inset:-2px;
  background: radial-gradient(400px 120px at 90% 0%, color-mix(in oklab, var(--accent2) 22%, transparent), transparent);
  pointer-events:none;
}
.hero-wrap { display:grid; grid-template-columns: 1.2fr .8fr; gap: 28px; align-items: center; }
.hero-left h1{ font-size: 52px; line-height:1.05; margin:0 0 10px; letter-spacing:.2px; }
.hero-sub{ font-size:18px; color: var(--muted); max-width: 60ch; }
.badges { display:flex; flex-wrap:wrap; gap:10px; margin-top:14px; }
.badges span{
  font-size:12px; padding:6px 10px; border-radius:999px;
  background: color-mix(in oklab, var(--accent) 16%, transparent);
  border:1px solid color-mix(in oklab, var(--accent) 36%, transparent);
}
.cta { display:flex; gap:12px; margin-top:16px; }
.btn-ghost{ background:transparent; border:1px solid rgba(255,255,255,.25); color:var(--text); }

.hero-right{
  justify-self: end; width: 280px; aspect-ratio:1; border-radius: 28px;
  background:
    conic-gradient(from 200deg at 50% 50%, color-mix(in oklab, var(--accent) 40%, transparent), transparent 40%),
    linear-gradient(135deg, color-mix(in oklab, var(--bg2) 70%, black), var(--card));
  border:1px solid rgba(255,255,255,.08); position:relative; box-shadow: 0 10px 40px rgba(0,0,0,.45);
}
.hero-avatar{
  position:absolute; inset:14px; border-radius: 22px;
  background:
    radial-gradient(120px 60px at 30% 10%, rgba(255,255,255,.07), transparent),
    linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02));
  display:grid; place-items:center; text-align:center; padding:14px;
}
.hero-avatar .initials{
  font-size:64px; font-weight:800;
  background: linear-gradient(45deg, var(--accent), var(--accent2));
  -webkit-background-clip:text; background-clip:text; color:transparent;
}
.hero-caption{ font-size:12px; color:var(--muted); margin-top:4px; }

.stats { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap:12px; }
.stat{
  padding:16px; text-align:center; border:1px solid rgba(255,255,255,.08);
  border-radius:14px; background: color-mix(in oklab, var(--bg1) 90%, transparent);
}
.stat h2{ margin:0; font-size:28px; }
.stat p{ margin:4px 0 0; color:var(--muted); font-size:12px; }

.section-title { display:flex; align-items:end; justify-content:space-between; gap:12px; margin-top:8px; }
.section-title h2 { margin:0; font-size:28px; }
.section-title small { color:var(--muted); }

.gallery{
  display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:14px;
}
.work{
  position:relative; overflow:hidden; border-radius:18px; padding:0; border:1px solid rgba(255,255,255,.08);
  background: var(--card);
}
.work .thumb{
  aspect-ratio:16/10; background:
    linear-gradient(120deg, color-mix(in oklab, var(--accent) 24%, transparent), transparent 35%),
    linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02));
  display:grid; place-items:center; font-weight:700; letter-spacing:.5px; opacity:.95;
}
.work:hover .thumb{ filter: saturate(1.2) brightness(1.06); }
.work .meta{ padding:14px; display:flex; align-items:center; justify-content:space-between; gap:8px; }
.work .meta .title{ font-weight:600; }
.work .meta .chip{ font-size:11px; padding:4px 8px; border-radius:999px; border:1px solid rgba(255,255,255,.18); }

.services{
  display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px;
}
.service{
  padding:16px; border-radius:16px; border:1px solid rgba(255,255,255,.08);
  background: color-mix(in oklab, var(--card) 85%, transparent);
}
.service h4{ margin:0 0 6px; }
.service p{ margin:0; color:var(--muted); font-size:13px; }

.clients{
  display:flex; flex-wrap:wrap; gap:10px; align-items:center;
  border:1px dashed rgba(255,255,255,.15); padding:12px; border-radius:14px;
  background: color-mix(in oklab, var(--bg2) 85%, black);
}
.client{
  padding:8px 12px; border-radius:999px; border:1px solid rgba(255,255,255,.12);
  font-size:12px; opacity:.9; background: rgba(255,255,255,.03);
}
.testimonials{
  display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:14px;
}
.testi{
  padding:16px; border-radius:16px; border:1px solid rgba(255,255,255,.08);
  background: color-mix(in oklab, var(--card) 92%, transparent);
}
.testi p{ margin:0 0 10px; }
.testi small{ color:var(--muted); }

.cta-banner{
  padding:22px; border-radius:18px; border:1px solid rgba(255,255,255,.1);
  background:
    radial-gradient(600px 200px at 10% 0%, color-mix(in oklab, var(--accent2) 18%, transparent), transparent),
    linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02));
  display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;
}
.cta-banner h3{ margin:0; }
@media (max-width: 900px){
  .hero-wrap{ grid-template-columns: 1fr; }
  .hero-right{ justify-self: start; width: 100%; max-width: 420px; }
}
</style>

<div class="home-page">

  <!-- Hero -->
  <section class="home-hero">
    <div class="hero-wrap">
      <div class="hero-left">
        <h1>Hi, I’m <span style="background:linear-gradient(45deg,var(--accent),var(--accent2));-webkit-background-clip:text;background-clip:text;color:transparent;">Masum Billah</span><br/>Graphic Designer</h1>
        <p class="hero-sub">
          I craft brand identities, social media creatives, UI assets, and print-ready designs.
          Clean aesthetics, bold typography, and vibrant storytelling—delivered on time.
        </p>
        <div class="badges">
          <span>Brand Identity</span>
          <span>Social Media Design</span>
          <span>UI Assets</span>
          <span>Print &amp; Packaging</span>
        </div>
        <div class="cta">
          <a class="btn" href="{{ route('projects') }}">View Portfolio</a>
          <a class="btn btn-ghost" href="{{ route('contact') }}">Contact Me</a>
        </div>
      </div>

      <div class="hero-right">
        <div class="hero-avatar">
          <div>
            <div class="initials">AK</div>
            <div class="hero-caption">Behance / Dribbble Ready</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Quick stats -->
  <section class="stats">
    <div class="stat"><h2>5+</h2><p>Years Experience</p></div>
    <div class="stat"><h2>120+</h2><p>Projects Delivered</p></div>
    <div class="stat"><h2>45+</h2><p>Happy Clients</p></div>
    <div class="stat"><h2>8</h2><p>Awards/Nominations</p></div>
  </section>

  <!-- Featured works -->
  <div class="section-title">
    <h2>Featured Works</h2>
    <small>Selected shots from recent client projects</small>
  </div>
  <section class="gallery">
    <article class="work">
      <div class="thumb">Brand Identity — “Bloom”</div>
      <div class="meta">
        <div class="title">Logo + Guidelines</div>
        <span class="chip">Branding</span>
      </div>
    </article>
    <article class="work">
      <div class="thumb">E-commerce Social Kit</div>
      <div class="meta">
        <div class="title">20 Post Templates</div>
        <span class="chip">Social</span>
      </div>
    </article>
    <article class="work">
      <div class="thumb">App UI Asset Pack</div>
      <div class="meta">
        <div class="title">Iconography + UI</div>
        <span class="chip">UI/UX</span>
      </div>
    </article>
    <article class="work">
      <div class="thumb">Coffee Packaging</div>
      <div class="meta">
        <div class="title">Box + Label Set</div>
        <span class="chip">Print</span>
      </div>
    </article>
  </section>

  <!-- Services -->
  <div class="section-title">
    <h2>Services</h2>
    <small>Flexible packages for startups & SMEs</small>
  </div>
  <section class="services">
    <div class="service">
      <h4>Brand Identity</h4>
      <p>Logo, color, typography, usage rules, and a tidy mini style-guide.</p>
    </div>
    <div class="service">
      <h4>Social Media Design</h4>
      <p>High-impact post & story templates tailored for consistent branding.</p>
    </div>
    <div class="service">
      <h4>UI Design Assets</h4>
      <p>Icons, illustrations, and marketing visuals ready for dev hand-off.</p>
    </div>
    <div class="service">
      <h4>Print & Packaging</h4>
      <p>Press-ready artwork: dielines, CMYK, bleed & export specs handled.</p>
    </div>
  </section>

  <!-- Testimonials -->
  <div class="section-title">
    <h2>What clients say</h2>
    <small>Real words from recent collaborations</small>
  </div>
  <section class="testimonials">
    <div class="testi">
      <p>“Masum elevated our brand from generic to premium in 3 weeks. Clear process and pixel-perfect assets.”</p>
      <small>— Sarah M., Bloom Organics</small>
    </div>
    <div class="testi">
      <p>“The social kit boosted our engagement by 3×. Everything came with editable files and export presets.”</p>
      <small>— Rafi H., Zayka Foods</small>
    </div>
    <div class="testi">
      <p>“Reliable, creative, and fast. Our app icons finally look cohesive across Dark & Light modes.”</p>
      <small>— Tanvir K., AppNexa</small>
    </div>
  </section>

  <!-- Clients -->
  <div class="section-title">
    <h2>Trusted by</h2>
    <small>Startups, studios & non-profits</small>
  </div>
  <section class="clients">
    <span class="client">Bloom Organics</span>
    <span class="client">Zayka Foods</span>
    <span class="client">AppNexa</span>
    <span class="client">City Studio</span>
    <span class="client">GreenHive</span>
    <span class="client">BNNRC</span>
  </section>

  <!-- CTA -->
  <section class="cta-banner">
    <h3>Have a project in mind?</h3>
    <div>
      <a class="btn" href="{{ route('projects') }}">See Full Portfolio</a>
      <a class="btn btn-ghost" href="{{ route('contact') }}">Let’s Work Together</a>
    </div>
  </section>

</div>
@endsection
