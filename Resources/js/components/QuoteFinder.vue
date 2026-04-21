<template>
    <div class="finder-container">
        <h2>Find Quote by ID</h2>

        <div class="search-box">
            <input v-model="searchId" type="number" placeholder="Enter quote ID..." @keyup.enter="findQuote"/>
            <button @click="findQuote" :disabled="loading">
                {{ loading ? 'Searching...' : 'Find' }}
            </button>
        </div>

        <div v-if="error" class="error">{{ error }}</div>

        <div v-if="result" class="quote-card">
            <p class="quote-text">"{{ result.quote }}"</p>
            <p class="quote-author">— {{ result.author }}</p>
            <small>ID: {{ result.id }}</small>
        </div>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import axios from 'axios'

interface Quote {
    id: number
    quote: string
    author: string
}

const searchId = ref<number | null>(null)
const result = ref<Quote | null>(null)
const loading = ref(false)
const error = ref<string | null>(null)

async function findQuote(): Promise<void> {
    if (!searchId.value) {
        error.value = 'Please enter a ID valid'
        return
    }

    loading.value = true
    error.value = null
    result.value = null

    try {
        const response = await axios.get(`/api/quotes/${searchId.value}`)
        result.value = response.data

    } catch (err: any) {
        if (err.response?.status === 404) {
            error.value = 'Quote not found'
        } else if (err.response?.status === 429) {
            error.value = `Rate limit reached. Try again in ${err.response.data.retry_after} seconds`
        } else {
            error.value = 'Something failed'
        }
    } finally {
        loading.value = false
    }
}
</script>

<style scoped>
.finder-container { 
    max-width: 800px; 
    margin: 0 auto; 
    padding: 20px; 
}
.search-box { 
    display: flex; 
    gap: 10px; 
    margin-bottom: 20px; 
}
.search-box input { 
    flex: 1; 
    padding: 8px; 
    font-size: 1em; 
    border: 1px solid #ddd; 
    border-radius: 4px; 
}
.search-box button { 
    padding: 8px 16px;
     cursor: pointer; 
}
.quote-card { 
    border: 1px solid #ddd;
    padding: 15px;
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
.error { 
    color: red; 
    padding: 10px; 
}
</style>