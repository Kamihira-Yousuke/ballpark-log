<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useHealthStore } from '../stores/health'

const healthStore = useHealthStore()

const statusLabel = computed(() => {
  if (healthStore.loading) {
    return '確認中'
  }

  return healthStore.isHealthy ? '接続済み' : '未接続'
})

const statusDetail = computed(() => {
  if (healthStore.loading) {
    return 'Laravel API とデータベースの状態を確認しています'
  }

  if (healthStore.error) {
    return healthStore.error
  }

  return healthStore.isHealthy
    ? 'Vue から Laravel API へ疎通できています'
    : 'backend コンテナと MySQL の起動状態を確認してください'
})

onMounted(() => {
  void healthStore.fetchHealth()
})
</script>

<template>
  <main class="app-shell">
    <div class="dashboard">
      <header class="masthead">
        <div>
          <p class="eyebrow">Issue #1 / Development Environment</p>
          <h1>Ballpark Log</h1>
          <p class="summary">
            試合予定・観戦予定・観戦記録を育てていくための初期開発環境です。
          </p>
        </div>
        <div class="score-bug" aria-label="API version v1">
          <span>v1</span>
          <span>API</span>
        </div>
      </header>

      <section class="status-panel" aria-label="development status">
        <div class="panel">
          <h2>API 疎通</h2>
          <div class="status-row">
            <span
              class="status-dot"
              :class="{ ok: healthStore.isHealthy, error: healthStore.error }"
              aria-hidden="true"
            />
            <div>
              <p class="status-title">{{ statusLabel }}</p>
              <p class="status-detail">{{ statusDetail }}</p>
            </div>
          </div>

          <div class="actions">
            <button
              class="primary-action"
              type="button"
              :disabled="healthStore.loading"
              @click="healthStore.fetchHealth"
            >
              再確認
            </button>
          </div>
        </div>

        <div class="panel">
          <h2>接続情報</h2>
          <dl class="meta-list">
            <div class="meta-item">
              <dt>Service</dt>
              <dd>{{ healthStore.health?.service ?? '-' }}</dd>
            </div>
            <div class="meta-item">
              <dt>API</dt>
              <dd>{{ healthStore.health?.api_version ?? '-' }}</dd>
            </div>
            <div class="meta-item">
              <dt>Database</dt>
              <dd>{{ healthStore.databaseStatus }}</dd>
            </div>
          </dl>
          <p v-if="healthStore.error" class="error-text">{{ healthStore.error }}</p>
        </div>
      </section>
    </div>
  </main>
</template>
