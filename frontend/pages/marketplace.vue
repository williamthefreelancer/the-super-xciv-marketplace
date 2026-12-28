<template>
  <div class="marketplace-page">
    <section class="hero">
      <div class="hero-content">
        <span class="badge">Marketplace</span>
        <h1>Browse Marketplace</h1>
        <p class="subtitle">Discover curated hospitality businesses, clubs, venues, and services.</p>
      </div>
    </section>

    <section class="marketplace-section">
      <div class="container">
        <div class="marketplace-header">
          <div class="marketplace-filters">
            <select class="filter-select" v-model="filters.category">
              <option value="all">All Categories</option>
              <option value="hospitality">Hospitality</option>
              <option value="clubs">Private Clubs</option>
              <option value="venues">Event Venues</option>
              <option value="services">Services</option>
              <option value="barndominiums">Barndominiums</option>
            </select>
            <select class="filter-select" v-model="filters.sort">
              <option value="featured">Featured</option>
              <option value="price-asc">Price: Low to High</option>
              <option value="price-desc">Price: High to Low</option>
              <option value="newest">Newest</option>
            </select>
          </div>
          <div class="marketplace-count">
            <span>{{ listings.length }} listings found</span>
          </div>
        </div>

        <div v-if="loading" class="loading-state">
          <p>Loading listings...</p>
        </div>

        <div v-else-if="error" class="error-state">
          <p>Failed to load listings: {{ error }}</p>
          <button @click="fetchListings" class="btn-primary">Retry</button>
        </div>

        <div v-else-if="listings.length === 0" class="empty-state">
          <p>No listings match your filters.</p>
        </div>

        <div v-else class="marketplace-grid">
          <article v-for="listing in listings" :key="listing.id" class="marketplace-card">
            <div class="marketplace-card-image">
              <img :src="listing.image || '/placeholder.svg'" :alt="listing.title" loading="lazy" />
            </div>
            <div class="marketplace-card-content">
              <span class="marketplace-card-category">{{ listing.category }}</span>
              <h3 class="marketplace-card-title">{{ listing.title }}</h3>
              <p class="marketplace-card-excerpt">{{ listing.excerpt }}</p>
              <div class="marketplace-card-footer">
                <span class="marketplace-card-price">{{ listing.price }}</span>
                <a :href="`/marketplace/${listing.slug}`" class="btn-primary btn-small">View Details</a>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useWpGraphql } from '@/composables/useWpGraphql'

const { query } = useWpGraphql()

const filters = ref({ category: 'all', sort: 'featured' })
const listings = ref([])
const loading = ref(true)
const error = ref(null)

const LISTINGS_QUERY = `
  query MarketplaceListings {
    marketplaceListings(where: { orderby: { field: date, order: DESC } }) {
      nodes {
        id
        title
        slug
        excerpt
        featuredImage {
          node {
            sourceUrl
          }
        }
      }
    }
  }
`

const fetchListings = async () => {
  loading.value = true
  try {
    const res = await query(LISTINGS_QUERY)
    listings.value = res.data?.marketplaceListings?.nodes?.map(node => ({
      id: node.id,
      title: node.title,
      category: 'venues',
      excerpt: node.excerpt || '',
      price: 'Contact for pricing',
      slug: node.slug,
      image: node.featuredImage?.node?.sourceUrl || null
    })) || []
  } catch (e) {
    error.value = e.message
    listings.value = []
  } finally {
    loading.value = false
  }
}

onMounted(fetchListings)
</script>

<style scoped>
.marketplace-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

.hero {
  min-height: 40vh;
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

.marketplace-section {
  padding: 4rem 0;
  background: #FFFFFF;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1.5rem;
}

.marketplace-header {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 2rem;
}

.marketplace-filters {
  display: flex;
  gap: 0.75rem;
}

.filter-select {
  padding: 0.75rem 1rem;
  border: 1px solid #E2E8F0;
  border-radius: 0.5rem;
  font-size: 0.9375rem;
  background: #FFFFFF;
  color: #0F172A;
  min-width: 200px;
}

.marketplace-count {
  font-size: 0.9375rem;
  color: #64748B;
}

.marketplace-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 1.5rem;
}

.marketplace-card {
  background: #FFFFFF;
  border: 1px solid #E2E8F0;
  border-radius: 0.75rem;
  overflow: hidden;
  transition: all 0.2s ease;
}

.marketplace-card:hover {
  border-color: #D4AF37;
  transform: translateY(-4px);
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.marketplace-card-image {
  height: 200px;
  overflow: hidden;
  background: #F8FAFC;
}

.marketplace-card-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.marketplace-card-content {
  padding: 1.5rem;
}

.marketplace-card-category {
  display: inline-block;
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #D4AF37;
  margin-bottom: 0.5rem;
}

.marketplace-card-title {
  font-size: 1.125rem;
  font-weight: 700;
  color: #0F172A;
  margin: 0 0 0.5rem;
}

.marketplace-card-excerpt {
  font-size: 0.9375rem;
  color: #64748B;
  margin-bottom: 1rem;
  line-height: 1.5;
}

.marketplace-card-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.marketplace-card-price {
  font-size: 1rem;
  font-weight: 700;
  color: #0F172A;
}

.btn-small {
  padding: 0.6rem 1rem;
  font-size: 0.875rem;
}

.empty-state {
  text-align: center;
  padding: 3rem;
  color: #64748B;
}

.loading-state, .error-state {
  text-align: center;
  padding: 3rem;
  color: #64748B;
}

.error-state .btn-primary {
  margin-top: 1rem;
}

@media (max-width: 768px) {
  .marketplace-header {
    flex-direction: column;
    align-items: stretch;
  }

  .marketplace-filters {
    flex-direction: column;
  }

  .filter-select {
    width: 100%;
  }
}
</style>
