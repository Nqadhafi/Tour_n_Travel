// composables/useTheme.js
import { ref, watch, onMounted } from 'vue'

const isDark = ref(true) // default dark

function applyTheme(dark) {
  const html = document.documentElement
  if (dark) {
    html.setAttribute('data-theme', 'dark')
    html.classList.remove('theme-light')
    html.classList.add('theme-dark')
  } else {
    html.setAttribute('data-theme', 'light')
    html.classList.remove('theme-dark')
    html.classList.add('theme-light')
  }
  localStorage.setItem('theme', dark ? 'dark' : 'light')
}

export function useTheme() {
  function toggleTheme() {
    isDark.value = !isDark.value
    applyTheme(isDark.value)
  }

  function setTheme(dark) {
    isDark.value = dark
    applyTheme(dark)
  }

  function initTheme() {
    const saved = localStorage.getItem('theme')
    // If saved preference exists, use it; else default to dark
    const prefersDark = saved !== 'light'
    isDark.value = prefersDark
    applyTheme(prefersDark)
  }

  return { isDark, toggleTheme, setTheme, initTheme }
}
