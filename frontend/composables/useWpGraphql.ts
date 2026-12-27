export function useWpGraphql() {
  const config = useRuntimeConfig()
  const endpoint = config.public.wpGraphqlEndpoint

  async function query<T = any>(gql: string, variables?: Record<string, any>) {
    return await $fetch<T>(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: { query: gql, variables }
    })
  }

  return { query }
}
