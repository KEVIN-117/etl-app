'use client'

import { useEffect, useState, useCallback } from 'react'
import { EtlRequest, ETLStatus } from '@/lib/types/etl'

interface UseEtlStatusOptions {
    requestId: string | null
    pollInterval?: number
    onStatusChange?: (status: ETLStatus) => void
    onComplete?: (data: EtlRequest) => void
}

interface UseEtlStatusReturn {
    data: EtlRequest | null
    isLoading: boolean
    error: Error | null
    isCompleted: boolean
    progress: number
}

export function useEtlStatus({
    requestId,
    pollInterval = 2000,
    onStatusChange,
    onComplete,
}: UseEtlStatusOptions): UseEtlStatusReturn {
    const [data, setData] = useState<EtlRequest | null>(null)
    const [isLoading, setIsLoading] = useState(false)
    const [error, setError] = useState<Error | null>(null)
    const [isCompleted, setIsCompleted] = useState(false)

    const fetchStatus = useCallback(async () => {
        if (!requestId) return

        try {
            setIsLoading(true)
            const response = await fetch(`/api/etl/status/63b056f4-8977-4fcd-a920-67982e9bb637`)

            if (!response.ok) {
                throw new Error('Failed to fetch ETL status')
            }

            const result: EtlRequest = await response.json()
            setData(result)
            setError(null)

            const previousStatus = data?.status
            if (previousStatus && previousStatus !== result.status) {
                onStatusChange?.(result.status)
            }

            const isFinished = ['success', 'failed', 'error'].includes(result.status)
            if (isFinished) {
                setIsCompleted(true)
                onComplete?.(result)
            }
        } catch (err) {
            setError(err instanceof Error ? err : new Error('Unknown error'))
        } finally {
            setIsLoading(false)
        }
    }, [requestId, data?.status, onStatusChange, onComplete])

    useEffect(() => {
        if (!requestId) return

        fetchStatus()
        const interval = setInterval(fetchStatus, pollInterval)

        return () => clearInterval(interval)
    }, [requestId, pollInterval, fetchStatus])

    const progress = calculateProgress(data)

    return {
        data,
        isLoading,
        error,
        isCompleted,
        progress,
    }
}

function calculateProgress(data: EtlRequest | null): number {
    if (!data) return 0

    switch (data.status) {
        case 'queued':
            return 10
        case 'processing':
            if (!data.result) return 30
            const datasets = data.result.datasets || {}
            const completed = Object.values(datasets).filter((d) => d.status === 'success').length
            const total = Object.keys(datasets).length
            if (total === 0) return 30
            return 30 + (completed / total) * 60
        case 'success':
            return 100
        case 'failed':
        case 'error':
            return 0
        default:
            return 0
    }
}
