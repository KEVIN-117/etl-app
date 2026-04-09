import { NextRequest, NextResponse } from 'next/server'
import { fetchStatsData } from '@/app/api/stats/proxy'

export async function GET(request: NextRequest) {
  try {
    const data = await fetchStatsData('/stats/admissions/by-year')
    return NextResponse.json(data)
  } catch (error) {
    console.error('Error:', error)
    return NextResponse.json(
      { error: 'Failed to fetch admissions data' },
      { status: 500 }
    )
  }
}
