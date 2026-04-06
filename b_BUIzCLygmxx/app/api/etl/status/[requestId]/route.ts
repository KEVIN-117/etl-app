import { NextRequest, NextResponse } from 'next/server'
import axios, { AxiosError } from 'axios'
import { EtlRequest } from '@/lib/types/etl'

const ETL_API_BASE = process.env.NEXT_PUBLIC_STATS_API_URL || 'http://127.0.0.1:8000/api/v1'

export async function GET(
    request: NextRequest,
    { params }: { params: Promise<{ requestId: string }> }
) {
    try {
        const { requestId } = await params

        const response = await axios.get<EtlRequest>(
            `${ETL_API_BASE}/run-etl/${requestId}`,
            {
                timeout: 10000,
            }
        )

        return NextResponse.json(response.data, { status: 200 })
    } catch (error) {
        const axiosError = error as AxiosError
        const status = axiosError.response?.status || 500
        const message = axiosError.message || 'Failed to fetch ETL status'

        return NextResponse.json(
            {
                error: message,
                details: axiosError.response?.data,
            },
            { status }
        )
    }
}
