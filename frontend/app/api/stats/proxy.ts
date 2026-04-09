import axios from 'axios'

const EXTERNAL_API_BASE = process.env.NEXT_PUBLIC_STATS_API_URL || 'http://127.0.0.1:8000/api/v1'

export async function fetchStatsData(endpoint: string, params?: Record<string, any>) {
  try {
    const url = `${EXTERNAL_API_BASE}${endpoint}`
    const response = await axios.get(url, {
      params,
      timeout: 30000,
    })
    return response.data
  } catch (error) {
    console.error(`Error fetching ${endpoint}:`, error)
    throw error
  }
}
