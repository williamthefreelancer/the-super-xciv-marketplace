<template>
  <div class="page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">Services</span>
        <h1>Hospitality services you can trust</h1>
        <p class="subtitle">Connect with concierge, consultant, immersive events, select events, club management, and barndominium service providers serving private membership clubs and high-net-worth clients.</p>
        <div class="hero-actions">
          <a href="/request-invite" class="btn-primary">Request Invite</a>
          <a href="/how-it-works" class="btn-secondary">How It Works</a>
        </div>
      </div>
    </section>

    <section class="features">
      <div class="container">
        <div class="section-header">
          <h2>Service categories</h2>
          <p>Verified service providers across the hospitality and private club ecosystem.</p>
        </div>
        <div class="feature-grid">
          <div class="feature-card">
            <div class="feature-icon">&#127926;</div>
            <h3>Concierge Services</h3>
            <p>Top-tier concierge providers for private membership clubs and high-net-worth clients.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">&#128187;</div>
            <h3>Consultants</h3>
            <p>Hospitality consultants, asset protection specialists, and holding company advisors.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">&#127915;</div>
            <h3>Immersive &amp; Select Events</h3>
            <p>Immersive events, select events, and club experiences owned by marketplace members.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">&#127968;</div>
            <h3>Barndominiums &amp; Clubs</h3>
            <p>Owned barndominiums, private clubs, and event venues for purchase, lease, or partnership.</p>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<style scoped>
.page {
  min-height: 100vh;
}
.hero {
  min-height: 60vh;
  display: flex;
  align-items: center;
  background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
  color: #FFFFFF;
  position: relative;
  overflow: hidden;
}
.hero::before {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background-image: radial-gradient(circle at 50% 50%, rgba(212, 175, 55, 0.15) 0%, transparent 60%);
  pointer-events: none;
}
.hero-content {
  position: relative;
  z-index: 1;
  text-align: center;
  max-width: 800px;
  margin: 0 auto;
}
.badge {
  display: inline-block;
  background: rgba(212, 175, 55, 0.2);
  border: 1px solid rgba(212, 175, 55, 0.4);
  color: #D4AF37;
  padding: 0.5rem 1rem;
  border-radius: 999px;
  font-size: 0.875rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 1.5rem;
}
.hero h1 {
  font-size: 3rem;
  font-weight: 800;
  line-height: 1.1;
  margin-bottom: 1.5rem;
  letter-spacing: -0.03em;
}
.subtitle {
  font-size: 1.25rem;
  opacity: 0.9;
  max-width: 600px;
  margin: 0 auto 2.5rem;
  line-height: 1.6;
}
.hero-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
}
.btn-primary {
  background: #D4AF37;
  color: #0F172A;
  border: none;
  padding: 1rem 2rem;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: all 0.2s ease;
}
.btn-primary:hover {
  background: #B89B2F;
  transform: translateY(-2px);
}
.btn-secondary {
  background: transparent;
  color: #FFFFFF;
  border: 1px solid rgba(255, 255, 255, 0.3);
  padding: 1rem 2rem;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: all 0.2s ease;
}
.btn-secondary:hover {
  border-color: #FFFFFF;
  background: rgba(255, 255, 255, 0.05);
}
.features {
  padding: 4rem 0;
  background: #FFFFFF;
}
.section-header {
  text-align: center;
  margin-bottom: 3rem;
}
.section-header h2 {
  font-size: 2.5rem;
  font-weight: 700;
  margin-bottom: 1rem;
}
.section-header p {
  font-size: 1.125rem;
  opacity: 0.7;
  max-width: 700px;
  margin: 0 auto;
}
.feature-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
}
.feature-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  padding: 2rem 1.5rem;
  text-align: center;
  transition: all 0.2s ease;
}
.feature-card:hover {
  border-color: #D4AF37;
  transform: translateY(-4px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}
.feature-icon {
  font-size: 2.5rem;
  margin-bottom: 1rem;
}
.feature-card h3 {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 0.75rem;
}
.feature-card p {
  font-size: 0.9375rem;
  opacity: 0.7;
  line-height: 1.6;
}
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}
@media (max-width: 768px) {
  .hero h1 { font-size: 2.25rem; }
  .hero-actions { flex-direction: column; align-items: center; }
  .btn-primary, .btn-secondary { width: 100%; max-width: 300px; text-align: center; }
}
</style>
