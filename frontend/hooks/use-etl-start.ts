'use client'

import { useState, useCallback } from 'react'
import { EtlInitResponse, EtlStartPayload } from '@/lib/types/etl'

interface UseEtlStartReturn {
    startEtl: (payload: EtlStartPayload) => Promise<string | null>
    isLoading: boolean
    error: Error | null
    requestId: string | null
}

export function useEtlStart(): UseEtlStartReturn {
    const [isLoading, setIsLoading] = useState(false)
    const [error, setError] = useState<Error | null>(null)
    const [requestId, setRequestId] = useState<string | null>(null)

    const startEtl = useCallback(async (payload: EtlStartPayload): Promise<string | null> => {
        try {
            setIsLoading(true)
            setError(null)

            const response = await fetch('/api/etl/start', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(payload),
            })

            if (!response.ok) {
                throw new Error('Failed to start ETL process')
            }

            const result: EtlInitResponse = await response.json()
            setRequestId(result.request_id)

            return result.request_id
        } catch (err) {
            const error = err instanceof Error ? err : new Error('Unknown error')
            setError(error)
            return null
        } finally {
            setIsLoading(false)
        }
    }, [])

    return {
        startEtl,
        isLoading,
        error,
        requestId,
    }
}
