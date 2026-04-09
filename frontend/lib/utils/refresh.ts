// Utilidades para refrescar datos del dashboard

export async function refreshAllStats() {
  // Trigger revalidation of all stats routes
  // This is useful for manual refresh buttons
  try {
    // Call all main endpoints to trigger cache revalidation
    const endpoints = [
      '/api/stats/admissions/by-year',
      '/api/stats/students/by-faculty?year=2025',
      '/api/stats/scholarships/amount',
      '/api/stats/scholarships/percentage',
      '/api/stats/scholarships/type-distribution',
    ]

    await Promise.all(
      endpoints.map(endpoint => fetch(endpoint, { cache: 'no-store' }))
    )

    return true
  } catch (error) {
    console.error('Error refreshing stats:', error)
    return false
  }
}

export function getFormattedDate(dateString: string): string {
  try {
    const date = new Date(dateString)
    return date.toLocaleDateString('es-ES', {
      year: 'numeric',
      month: 'long',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    })
  } catch {
    return dateString
  }
}

export function getTimeAgo(dateString: string): string {
  try {
    const date = new Date(dateString)
    const now = new Date()
    const secondsAgo = Math.floor((now.getTime() - date.getTime()) / 1000)

    if (secondsAgo < 60) return 'hace unos segundos'
    if (secondsAgo < 3600) return `hace ${Math.floor(secondsAgo / 60)} minutos`
    if (secondsAgo < 86400) return `hace ${Math.floor(secondsAgo / 3600)} horas`
    if (secondsAgo < 604800) return `hace ${Math.floor(secondsAgo / 86400)} días`
    
    return getFormattedDate(dateString)
  } catch {
    return dateString
  }
}
