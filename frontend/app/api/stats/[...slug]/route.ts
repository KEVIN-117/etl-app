import { NextRequest, NextResponse } from 'next/server'
import { fetchStatsData } from '@/app/api/stats/proxy'

export async function GET(
  request: NextRequest,
  { params }: { params: Promise<{ slug: string[] }> }
) {
  try {
    const { slug } = await params
    const endpoint = `/stats/${slug.join('/')}`
    const searchParams = request.nextUrl.searchParams
    const queryParams: Record<string, string> = {}

    for (const [key, value] of searchParams) {
      queryParams[key] = value
    }

    const data = await fetchStatsData(endpoint, Object.keys(queryParams).length > 0 ? queryParams : undefined)
    return NextResponse.json(data, {
      headers: {
        'Cache-Control': 'public, s-maxage=3600, stale-while-revalidate=86400',
      },
    })
  } catch (error) {
    console.error('Error:', error)
    return NextResponse.json(
      { error: 'Failed to fetch statistics' },
      { status: 500 }
    )
  }
}
