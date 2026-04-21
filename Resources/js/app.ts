import { createApp } from 'vue'
import QuoteList from './components/QuoteList.vue'
import QuoteFinder from './components/QuoteFinder.vue'

const listEl = document.getElementById('quote-list')
if (listEl) {
    createApp(QuoteList).mount(listEl)
}

const finderEl = document.getElementById('quote-finder')
if (finderEl) {
    createApp(QuoteFinder).mount(finderEl)
}