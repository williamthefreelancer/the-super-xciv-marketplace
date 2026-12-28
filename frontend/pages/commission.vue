<template>
  <div class="page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">20% Commission</span>
        <h1>Earn 20% promoting the marketplace</h1>
        <p class="subtitle">Promote The Super Ninety Four and earn a 20% commission on anything sellers sell through your referral. No cap. No minimum. Just results.</p>
        <div class="hero-actions">
          <a href="/request-invite" class="btn-accent">Become a Promoter</a>
        </div>
      </div>
    </section>

    <section class="commission">
      <div class="container">
        <div class="commission-card">
          <div class="commission-badge">20%<sup>commission</sup></div>
          <h2>How it works</h2>
          <p>As a marketplace promoter, you earn 20% commission on every sale generated through your referral link. Payouts are uncapped with no minimum threshold.</p>
          <div class="steps">
            <div class="step">
              <div class="step-number">1</div>
              <h3>Request an invite</h3>
              <p>Apply for marketplace access as a promoter.</p>
            </div>
            <div class="step">
              <div class="step-number">2</div>
              <h3>Share your link</h3>
              <p>Promote listings and refer buyers and sellers.</p>
            </div>
            <div class="step">
              <div class="step-number">3</div>
              <h3>Earn 20%</h3>
              <p>Collect commission on every sale through your referral.</p>
            </div>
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
  transition: all 0.2s ease;
}
.btn-accent:hover {
  background: #059669;
}
.commission {
  padding: 4rem 0;
  background: #F8FAFC;
}
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}
.commission-card {
  background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
  color: #FFFFFF;
  border-radius: 1rem;
  padding: 3rem 2rem;
  text-align: center;
  max-width: 700px;
  margin: 0 auto;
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
.steps {
  display: flex;
  gap: 2rem;
  justify-content: center;
  margin-top: 3rem;
}
.step {
  text-align: center;
  max-width: 200px;
}
.step-number {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 2.5rem;
  height: 2.5rem;
  background: #D4AF37;
  color: #0F172A;
  border-radius: 50%;
  font-size: 1.25rem;
  font-weight: 900;
  margin-bottom: 1rem;
}
.step h3 {
  font-size: 1.25rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}
.step p {
  font-size: 0.9375rem;
  opacity: 0.8;
  line-height: 1.6;
}
@media (max-width: 768px) {
  .hero h1 { font-size: 2.25rem; }
  .steps { flex-direction: column; align-items: center; gap: 1.5rem; }
}
</style>
