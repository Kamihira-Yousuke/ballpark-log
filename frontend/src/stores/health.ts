import { computed, ref } from 'vue'
import { defineStore } from 'pinia'
import { apiClient } from '../api/http'
import type { HealthResponse } from '../types/health'

export const useHealthStore = defineStore('health', () => {
  const health = ref<HealthResponse | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  const databaseStatus = computed(() => health.value?.checks.database ?? 'unknown')
  const isHealthy = computed(() => health.value?.status === 'ok' && databaseStatus.value === 'ok')

  async function fetchHealth() {
    loading.value = true
    error.value = null

    try {
      const response = await apiClient.get<HealthResponse>('/health')
      health.value = response.data
    } catch {
      health.value = null
      error.value = 'API に接続できませんでした'
    } finally {
      loading.value = false
    }
  }

  return {
    databaseStatus,
    error,
    fetchHealth,
    health,
    isHealthy,
    loading,
  }
})
