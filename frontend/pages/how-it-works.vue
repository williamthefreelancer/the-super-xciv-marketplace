<template>
  <div class="page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">How It Works</span>
        <h1>How the marketplace works</h1>
        <p class="subtitle">A private, invitation-only marketplace connecting qualified buyers and sellers in hospitality, private membership clubs, and commercial real estate.</p>
      </div>
    </section>

    <section class="steps">
      <div class="container">
        <div class="section-header">
          <h2>Four simple steps</h2>
          <p>From invitation to closed deal, here is how The Super Ninety Four marketplace works.</p>
        </div>
        <div class="step-grid">
          <div class="step-card">
            <div class="step-number">1</div>
            <h3>Request an invite</h3>
            <p>Apply for membership. Access is invitation-only to maintain quality and trust among participants.</p>
          </div>
          <div class="step-card">
            <div class="step-number">2</div>
            <h3>Browse listings</h3>
            <p>Once approved, browse curated hospitality assets, clubs, barndominiums, and commercial real estate.</p>
          </div>
          <div class="step-card">
            <div class="step-number">3</div>
            <h3>Connect &amp; transact</h3>
            <p>Reach out to verified sellers and service providers directly through the marketplace.</p>
          </div>
          <div class="step-card">
            <div class="step-number">4</div>
            <h3>Earn commission</h3>
            <p>Promote the marketplace and earn 20% commission on sales generated through your referral.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="cta">
      <div class="container">
        <div class="cta-card">
          <h2>Ready to buy, sell, and grow?</h2>
          <p>Join an invitation-only marketplace built for hospitality owners, club operators, and holding companies.</p>
          <a href="/request-invite" class="btn-primary">Request Invite</a>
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
  min-height: 50vh;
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
.steps {
  padding: 4rem 0;
  background: #FFFFFF;
}
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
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
.step-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
}
.step-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  padding: 2rem 1.5rem;
  text-align: center;
  transition: all 0.2s ease;
}
.step-card:hover {
  border-color: #D4AF37;
  transform: translateY(-4px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}
.step-number {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 3rem;
  height: 3rem;
  background: #D4AF37;
  color: #0F172A;
  border-radius: 50%;
  font-size: 1.5rem;
  font-weight: 900;
  margin-bottom: 1rem;
}
.step-card h3 {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 0.75rem;
}
.step-card p {
  font-size: 0.9375rem;
  opacity: 0.7;
  line-height: 1.6;
}
.cta {
  padding: 4rem 0;
  background: #F8FAFC;
}
.cta-card {
  background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
  color: #FFFFFF;
  border-radius: 1rem;
  padding: 3rem 2rem;
  text-align: center;
  max-width: 700px;
  margin: 0 auto;
}
.cta-card h2 {
  font-size: 2.25rem;
  font-weight: 800;
  margin-bottom: 1rem;
}
.cta-card p {
  font-size: 1.125rem;
  opacity: 0.9;
  margin-bottom: 2rem;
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
@media (max-width: 768px) {
  .hero h1 { font-size: 2.25rem; }
  .step-grid { grid-template-columns: 1fr; }
}
</style>
