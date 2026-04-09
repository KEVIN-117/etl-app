import { NextRequest, NextResponse } from 'next/server'
import axios, { AxiosError } from 'axios'
import { EtlHistoryItem, EtlInitResponse } from '@/lib/types/etl'

const ETL_API_BASE = process.env.NEXT_PUBLIC_STATS_API_URL || 'http://127.0.0.1:8000/api/v1'

export async function GET() {
    try {

        const response = await axios.get<EtlHistoryItem[]>(
            `${ETL_API_BASE}/etl/history`,
            {
                timeout: 10000,
            }
        )
        console.log(response.data);

        return NextResponse.json(response.data, { status: 202 })
    } catch (error) {
        const axiosError = error as AxiosError
        const status = axiosError.response?.status || 500
        const message = axiosError.message || 'Failed to start ETL process'

        return NextResponse.json(
            {
                error: message,
                details: axiosError.response?.data,
            },
            { status }
        )
    }
}
