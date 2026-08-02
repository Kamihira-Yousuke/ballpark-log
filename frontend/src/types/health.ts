export interface HealthResponse {
  status: 'ok' | 'degraded'
  service: string
  api_version: string
  checks: {
    database: 'ok' | 'error'
  }
}
