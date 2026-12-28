<template>
  <div class="page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">Request Invite</span>
        <h1>Request your invitation</h1>
        <p class="subtitle">Membership is by invitation only. Apply for access to join buyers, sellers, and service providers in the marketplace.</p>
      </div>
    </section>

    <section class="invite">
      <div class="container">
        <div class="invite-card">
          <h2>Apply for access</h2>
          <p>Complete the form below to request an invitation to The Super Ninety Four marketplace.</p>
          <form class="invite-form" @submit.prevent="submitForm">
            <div class="form-group">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" id="name" name="name" class="form-input" required placeholder="John Doe" />
            </div>
            <div class="form-group">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" class="form-input" required placeholder="john@example.com" />
            </div>
            <div class="form-group">
              <label for="role" class="form-label">I am a</label>
              <select id="role" name="role" class="form-input">
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
                <option value="service-provider">Service Provider</option>
                <option value="investor">Investor</option>
              </select>
            </div>
            <div class="form-group">
              <label for="message" class="form-label">Tell us about yourself</label>
              <textarea id="message" name="message" class="form-textarea" rows="4" required placeholder="Describe your background and interest in the marketplace..."></textarea>
            </div>
            <button type="submit" class="btn-primary btn-block">Submit Application</button>
          </form>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
function submitForm() {
  alert('Application submitted. We will review your request and follow up via email.')
}
</script>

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
.invite {
  padding: 4rem 0;
  background: #FFFFFF;
}
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}
.invite-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 1rem;
  padding: 3rem 2rem;
  max-width: 600px;
  margin: 0 auto;
}
.invite-card h2 {
  font-size: 2rem;
  font-weight: 700;
  margin-bottom: 1rem;
  text-align: center;
}
.invite-card p {
  font-size: 1rem;
  opacity: 0.7;
  text-align: center;
  margin-bottom: 2rem;
}
.invite-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}
.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}
.form-label {
  font-size: 0.9375rem;
  font-weight: 600;
  color: #0F172A;
}
.form-input, .form-textarea {
  padding: 0.75rem 1rem;
  border: 1px solid #E2E8F0;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-family: inherit;
  background: #FFFFFF;
  color: #0F172A;
}
.form-input:focus, .form-textarea:focus {
  outline: none;
  border-color: #D4AF37;
  box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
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
.btn-block {
  width: 100%;
}
@media (max-width: 768px) {
  .hero h1 { font-size: 2.25rem; }
  .invite-card { padding: 2rem 1.5rem; }
}
</style>
