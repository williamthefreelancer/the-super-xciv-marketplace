<template>
  <div class="listing-page">
    <section class="listing-hero" v-if="listing">
      <div class="container">
        <div class="listing-hero-content">
          <span class="listing-badge">{{ listing.category }}</span>
          <h1 class="listing-title">{{ listing.title }}</h1>
          <div class="listing-meta">
            <span class="listing-price">{{ listing.price }}</span>
            <span class="listing-location">{{ listing.location }}</span>
          </div>
          <p class="listing-description">{{ listing.description }}</p>
          <div class="listing-actions">
            <a href="/request-invite" class="btn-primary">Request Access</a>
            <a href="/marketplace" class="btn-secondary">Back to Marketplace</a>
          </div>
        </div>
      </div>
    </section>

    <section v-else class="loading-section">
      <div class="container">
        <p>Loading listing...</p>
      </div>
    </section>
  </div>
</template>

<script setup>
import { useRoute } from 'vue-router'
import { ref, computed } from 'vue'

const route = useRoute()

const allListings = ref([
  {
    id: 1,
    title: 'Turnkey Hospitality Venue',
    category: 'venues',
    description: 'A fully operational event venue in downtown district with established clientele, commercial kitchen, and flexible event spaces. Perfect for weddings, corporate events, and private gatherings.',
    price: '$450,000',
    location: 'Downtown District',
    slug: 'turnkey-hospitality-venue'
  },
  {
    id: 2,
    title: 'Private Membership Club',
    category: 'clubs',
    description: 'Exclusive members-only club with bar, dining, lounge, and event spaces. Established member base with recurring dues revenue.',
    price: '$750,000',
    location: 'Historic District',
    slug: 'private-membership-club'
  },
  {
    id: 3,
    title: 'Barndominium Property',
    category: 'barndominiums',
    description: 'Modern barndominium with commercial kitchen, event barn, and 5 acres of land. Zoned for hospitality and events.',
    price: '$320,000',
    location: 'Suburban',
    slug: 'barndominium-property'
  },
  {
    id: 4,
    title: 'Hospitality Consulting Services',
    category: 'services',
    description: 'Full-service hospitality consulting for hotels, bars, restaurants, and private clubs. Operations, marketing, and staffing.',
    price: '$150/hour',
    location: 'Remote / On-site',
    slug: 'hospitality-consulting-services'
  }
])

const listing = computed(() => allListings.value.find(l => l.slug === route.params.slug))
</script>

<style scoped>
.listing-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.listing-hero {
  background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
  color: #FFFFFF;
  padding: 4rem 0;
  position: relative;
  overflow: hidden;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.listing-hero-content {
  max-width: 800px;
  margin: 0 auto;
  text-align: center;
  position: relative;
  z-index: 1;
}

.listing-badge {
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

.listing-title {
  font-size: 3rem;
  font-weight: 800;
  line-height: 1.1;
  margin-bottom: 1rem;
  letter-spacing: -0.03em;
}

.listing-meta {
  display: flex;
  gap: 1.5rem;
  justify-content: center;
  margin-bottom: 1.5rem;
  font-size: 1.125rem;
  opacity: 0.9;
}

.listing-price {
  font-weight: 800;
  color: #D4AF37;
}

.listing-location {
  display: flex;
  align-items: center;
  gap: 0.25rem;
  color: rgba(255, 255, 255, 0.8);
}

.listing-description {
  font-size: 1.125rem;
  line-height: 1.7;
  max-width: 700px;
  margin: 0 auto 2rem;
  opacity: 0.9;
}

.listing-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
}

.btn-secondary {
  background: transparent;
  color: #FFFFFF;
  border: 1px solid rgba(255, 255, 255, 0.3);
  padding: 1rem 2rem;
  border-radius: 0.5rem;
  font-size: 1rem;
  font-weight: 600;
  text-decoration: none;
  display: inline-block;
  transition: all 0.2s ease;
}

.btn-secondary:hover {
  border-color: #FFFFFF;
  background: rgba(255, 255, 255, 0.05);
}

.loading-section {
  padding: 4rem 0;
  text-align: center;
}
</style>
