// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  runtimeConfig: {
    public: {
      wpGraphqlEndpoint: 'http://localhost:8080/graphql'
    }
  },
  css: [
    '~/assets/css/main.css'
  ],
  app: {
    head: {
      title: 'The Super Ninety Four - Invitation-Only Hospitality Marketplace',
      meta: [
        { name: 'description', content: 'A 100% free, invitation-only marketplace for hospitality companies, private membership club operators, and holding companies that own turnkey commercial real estate assets.' }
      ]
    }
  }
})
