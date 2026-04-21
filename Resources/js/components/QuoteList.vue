<template>
    <div class="quotes-container">
        <h2>Quotes</h2>
        <div v-if="loading">Loading quotes...</div>
        <div v-if="error" class="error">{{ error }}</div>

        <div v-if="!loading && !error">
            <div v-for="quote in quotes" :key="quote.id" class="quote-card">
                <p class="quote-text">"{{ quote.quote }}"</p>
                <p class="quote-author">— {{ quote.author }}</p>
            </div>

            <div class="pagination">
                <button :disabled="currentPage === 1" @click="changePage(currentPage - 1)">
                    Previous
                </button>

                <span>Page {{ currentPage }} of {{ totalPages }}</span>

                <button :disabled="currentPage === totalPages" @click="changePage(currentPage + 1)">
                    Next
                </button>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from 'axios'

interface Quote {
    id: number
    quote: string
    author: string
}

const quotes = ref<Quote[]>([])
const loading = ref(false)
const error = ref<string | null>(null)
const currentPage = ref(1)
const totalPages = ref(1)
const limit = 10

async function loadQuotes(page: number): Promise<void> {
    loading.value = true
    error.value = null

    try {
        const response = await axios.get('/api/quotes', {params: { page, limit }})

        quotes.value = response.data.quotes
        totalPages.value = Math.ceil(response.data.total / limit)
        currentPage.value = page

    } catch (err: any) {
        if (err.response?.status === 429) {
            error.value = `Rate limit reached. Try again in ${err.response.data.retry_after} seconds`
        } else {
            error.value = 'Failed to load quotes.'
        }
    } finally {
        loading.value = false
    }
}

function changePage(page: number): void {
    loadQuotes(page)
}

onMounted(() => {
    loadQuotes(1)
})
</script>

<style scoped>
.quotes-container { 
    max-width: 800px; 
    margin: 0 auto; 
    padding: 20px; 
}
.quote-card { 
    border: 1px solid #ddd; 
    padding: 15px; 
    margin: 10px 0; 
    border-radius: 8px; 
}
.quote-text { 
    font-style: italic; 
    font-size: 1.1em; 
}
.quote-author { 
    color: #666;
    text-align: right; 
}
.pagination { 
    display: flex; 
    justify-content: center; 
    align-items: center; 
    gap: 15px; 
    margin-top: 20px; 
}
.pagination button { 
    padding: 8px 16px;
     cursor: pointer; 
}
.pagination button:disabled { 
    opacity: 0.5; 
    cursor: not-allowed; 
}
.error { 
    color: red; 
    padding: 10px; 
}
</style>