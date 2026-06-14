<template>
  <footer class="app-footer">
    <div class="footer-inner">

      <!-- Brand Section -->
      <div class="footer-brand">
        <div class="footer-logo">
          <span class="footer-logo-main">Putra Tour</span>
          <span class="footer-logo-sub">Organizer</span>
        </div>
        <p class="footer-tagline">{{ settings.app_tagline || 'Exclusive & Private Tour Experience' }}</p>
        <div class="footer-socials">
          <a v-if="settings.social_instagram" :href="settings.social_instagram" target="_blank" class="social-link" aria-label="Instagram">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
          </a>
          <a v-if="settings.social_tiktok" :href="settings.social_tiktok" target="_blank" class="social-link" aria-label="TikTok">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V9a8.16 8.16 0 0 0 4.78 1.52V7.07a4.85 4.85 0 0 1-1.01-.38z"/></svg>
          </a>
          <a v-if="settings.social_youtube" :href="settings.social_youtube" target="_blank" class="social-link" aria-label="YouTube">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.54C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.96A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>
          </a>
          <a v-if="settings.social_facebook" :href="settings.social_facebook" target="_blank" class="social-link" aria-label="Facebook">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="footer-col">
        <h4 class="footer-col-title">{{ t('footer.quickLinks') }}</h4>
        <nav class="footer-nav">
          <RouterLink to="/"         class="footer-link">{{ t('nav.home') }}</RouterLink>
          <RouterLink to="/packages" class="footer-link">{{ t('nav.packages') }}</RouterLink>
          <RouterLink to="/track"    class="footer-link">{{ t('nav.track') }}</RouterLink>
          <RouterLink to="/contact"  class="footer-link">{{ t('nav.contact') }}</RouterLink>
        </nav>
      </div>

      <!-- Contact -->
      <div class="footer-col">
        <h4 class="footer-col-title">{{ t('footer.contact') }}</h4>
        <div class="footer-contact-list">
          <a v-if="settings.contact_whatsapp" :href="`https://wa.me/${settings.contact_whatsapp}`" target="_blank" class="footer-contact-item">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            {{ settings.contact_whatsapp }}
          </a>
          <a v-if="settings.contact_email" :href="`mailto:${settings.contact_email}`" class="footer-contact-item">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            {{ settings.contact_email }}
          </a>
          <div v-if="settings.contact_address" class="footer-contact-item static">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            {{ settings.contact_address }}
          </div>
          <div v-if="settings.operating_hours" class="footer-contact-item static">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            {{ settings.operating_hours }}
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="footer-bottom">
      <p>© {{ new Date().getFullYear() }} Putra Tour Organizer. {{ t('footer.rights') }}</p>
      <div class="footer-bottom-links">
        <a href="#" class="footer-bottom-link">Privacy Policy</a>
        <span class="footer-divider">·</span>
        <a href="#" class="footer-bottom-link">Terms of Service</a>
      </div>
    </div>
  </footer>
</template>

<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { useUiStore } from '@/stores/ui'
import { storeToRefs } from 'pinia'

const { t } = useI18n()
const uiStore = useUiStore()
const { siteSettings } = storeToRefs(uiStore)
const settings = computed(() => siteSettings.value || {})
</script>

<style scoped>
.app-footer {
  background: var(--theme-footer-bg);
  border-top: 1px solid var(--theme-footer-border);
  padding: 4rem 1.5rem 0;
  margin-top: auto;
}

.footer-inner {
  max-width: 1280px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 2fr 1fr 1.5fr;
  gap: 3rem;
  padding-bottom: 3rem;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

/* Brand */
.footer-logo { display: flex; flex-direction: column; line-height: 1.1; margin-bottom: 1rem; }
.footer-logo-main { font-family: 'Playfair Display', serif; font-size: 1.4rem; font-weight: 700; color: var(--color-gold); }
.footer-logo-sub  { font-size: 0.7rem; letter-spacing: 0.2em; text-transform: uppercase; color: rgba(247,244,239,0.5); }
.footer-tagline   { color: rgba(247,244,239,0.55); font-size: 0.875rem; line-height: 1.6; margin-bottom: 1.5rem; }

.footer-socials { display: flex; gap: 0.75rem; }
.social-link {
  width: 36px; height: 36px;
  display: flex; align-items: center; justify-content: center;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 50%;
  color: rgba(247,244,239,0.6);
  transition: all 0.2s;
  text-decoration: none;
}
.social-link:hover { background: rgba(201,168,76,0.15); border-color: var(--color-gold); color: var(--color-gold); transform: translateY(-2px); }

/* Columns */
.footer-col-title {
  font-size: 0.7rem;
  font-weight: 600;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--color-gold);
  margin-bottom: 1.25rem;
}
.footer-nav { display: flex; flex-direction: column; gap: 0.5rem; }
.footer-link {
  color: rgba(247,244,239,0.55);
  text-decoration: none;
  font-size: 0.875rem;
  transition: color 0.2s;
  width: fit-content;
}
.footer-link:hover { color: var(--color-gold); }

/* Contact */
.footer-contact-list { display: flex; flex-direction: column; gap: 0.75rem; }
.footer-contact-item {
  display: flex; align-items: flex-start; gap: 0.6rem;
  color: rgba(247,244,239,0.55);
  text-decoration: none;
  font-size: 0.875rem;
  line-height: 1.4;
  transition: color 0.2s;
}
.footer-contact-item:not(.static):hover { color: var(--color-gold); }
.footer-contact-item svg { margin-top: 2px; flex-shrink: 0; color: var(--color-gold); opacity: 0.7; }

/* Bottom */
.footer-bottom {
  max-width: 1280px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.25rem 0;
  font-size: 0.8rem;
  color: rgba(247,244,239,0.3);
}
.footer-bottom-links { display: flex; gap: 0.5rem; align-items: center; }
.footer-bottom-link  { color: rgba(247,244,239,0.3); text-decoration: none; transition: color 0.2s; }
.footer-bottom-link:hover { color: var(--color-gold); }
.footer-divider { color: rgba(247,244,239,0.2); }

@media (max-width: 900px) {
  .footer-inner { grid-template-columns: 1fr 1fr; }
  .footer-brand { grid-column: 1 / -1; }
}
@media (max-width: 580px) {
  .footer-inner { grid-template-columns: 1fr; gap: 2rem; }
  .footer-bottom { flex-direction: column; gap: 0.5rem; text-align: center; }
}
</style>
