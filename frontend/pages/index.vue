<template>
  <div class="home-page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">Invitation Only</span>
        <h1>The marketplace where hospitality owners sell more<br>and buyers find the best services.</h1>
        <p class="subtitle">A private, invitation-only marketplace for hospitality companies, private membership club operators, and holding companies that own turnkey commercial real estate assets in LLC and holding company structures with asset protection.</p>
        <div class="hero-actions">
          <a href="/request-invite" class="btn-primary">Request Invite</a>
          <a href="/how-it-works" class="btn-secondary">How It Works</a>
        </div>
      </div>
    </section>

    <section class="features">
      <div class="container">
        <div class="section-header">
          <h2>Every tool you need</h2>
          <p>Tools to help sellers close more deals and buyers discover the best hospitality services, venues, and operators.</p>
        </div>
        <div class="feature-grid">
          <div class="feature-card">
            <div class="feature-icon">&#128279;</div>
            <h3>For Sellers</h3>
            <p>List your hospitality business, club, barndominium, or asset. Reach qualified buyers who are pre-vetted and ready to transact.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">&#128274;</div>
            <h3>For Buyers</h3>
            <p>Browse curated listings of turnkey assets, clubs, and hospitality operators. Find exactly what you're looking for.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">&#127926;</div>
            <h3>Concierge Services</h3>
            <p>Connect with top-tier concierge providers who serve private membership clubs and high-net-worth clients.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">&#128187;</div>
            <h3>Consultants</h3>
            <p>Find hospitality consultants, asset protection specialists, and holding company advisors who understand your structure.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">&#127915;</div>
            <h3>Immersive & Select Events</h3>
            <p>Discover and book immersive events, select events, and club experiences owned by marketplace members.</p>
          </div>
          <div class="feature-card">
            <div class="feature-icon">&#127968;</div>
            <h3>Barndominiums & Clubs</h3>
            <p>Explore owned barndominiums, private clubs, and event venues available for purchase, lease, or partnership.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="commission">
      <div class="container">
        <div class="commission-card">
          <div class="commission-badge">20%<sup>commission</sup></div>
          <h2>Earn 20% commission promoting the marketplace</h2>
          <p>If you're aligned with our mission, you can promote The Super Ninety Four and earn a 20% commission on anything sellers sell through your referral. No cap. No minimum. Just results.</p>
          <a href="/request-invite" class="btn-accent">Become a Promoter</a>
        </div>
      </div>
    </section>

    <section class="invite">
      <div class="container">
        <div class="invite-card">
          <h2>Request your invitation</h2>
          <p>Membership is by invitation only. Apply for access to join buyers, sellers, and service providers in the marketplace.</p>
          <a href="/request-invite" class="btn-primary">Apply for Invite</a>
        </div>
      </div>
    </section>
  </div>
</template>

<style scoped>
.home-page {
  min-height: 100vh;
}

.hero {
  min-height: 70vh;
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

.commission {
  padding: 4rem 0;
  background: #F8FAFC;
}

.commission-card {
  background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
  color: #FFFFFF;
  border-radius: 1rem;
  padding: 3rem 2rem;
  text-align: center;
}

.commission-badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  background: rgba(212, 175, 55, 0.15);
  border: 1px solid rgba(212, 175, 55, 0.4);
  color: #D4AF37;
  padding: 1.5rem 2rem;
  border-radius: 0.75rem;
  font-size: 3rem;
  font-weight: 900;
  margin-bottom: 1rem;
}

.commission-badge sup {
  font-size: 1rem;
  font-weight: 600;
  top: -1em;
  position: relative;
}

.commission-card h2 {
  font-size: 2.25rem;
  font-weight: 800;
  margin-bottom: 1rem;
}

.commission-card p {
  font-size: 1.125rem;
  opacity: 0.9;
  margin-bottom: 2rem;
}

.btn-accent {
  background: #10B981;
  color: #FFFFFF;
  border: none;
  padding: 1rem 2rem;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 700;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
}

.btn-accent:hover {
  background: #059669;
}

.invite {
  padding: 4rem 0;
  background: #FFFFFF;
}

.invite-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 1rem;
  padding: 3rem 2rem;
  text-align: center;
  max-width: 600px;
  margin: 0 auto;
}

.invite-card h2 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.invite-card p {
  opacity: 0.7;
  margin-bottom: 2rem;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

@media (max-width: 768px) {
  .hero h1 {
    font-size: 2.25rem;
  }
  .hero-actions {
    flex-direction: column;
    align-items: center;
  }
  .btn-primary, .btn-secondary, .btn-accent {
    width: 100%;
    max-width: 300px;
    text-align: center;
  }
  .commission-badge {
    font-size: 2rem;
    padding: 1rem 1.5rem;
  }
}
</style>
