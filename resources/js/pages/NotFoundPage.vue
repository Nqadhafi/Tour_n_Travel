<template>
    <div class="not-found-page">
        <div class="container">
            <div class="not-found-content">
                <div class="not-found-code">404</div>
                <h1 class="not-found-title">{{ t('errors.notFound') }}</h1>
                <p class="not-found-subtitle">The page you're looking for doesn't exist or has been moved.</p>
                <router-link to="/" class="btn btn-primary btn-lg">
                    ← Back to Home
                </router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
const { t } = useI18n()
</script>

<style scoped>
.not-found-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--color-bg);
}

.not-found-content {
    text-align: center;
    padding: var(--space-16);
}

.not-found-code {
    font-family: var(--font-heading);
    font-size: 8rem;
    font-weight: 700;
    color: var(--color-primary);
    opacity: 0.15;
    line-height: 1;
    margin-bottom: var(--space-4);
}

.not-found-title {
    font-family: var(--font-heading);
    font-size: var(--text-3xl);
    color: var(--color-primary);
    margin-bottom: var(--space-4);
}

.not-found-subtitle {
    color: var(--color-text-muted);
    margin-bottom: var(--space-8);
    font-size: var(--text-lg);
}
</style>
