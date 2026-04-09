import useSWR from 'swr'
import { apiClient } from '@/lib/axios-client'

const fetcher = async (url: string) => {
  const response = await apiClient.get(url)
  return response.data
}

export function useFetchStats<T>(
  endpoint: string,
  params?: Record<string, any>
) {
  const queryString = params
    ? '?' + new URLSearchParams(params).toString()
    : ''

  const { data, error, isLoading, mutate } = useSWR<T>(
    endpoint ? `${endpoint}${queryString}` : null,
    fetcher,
    {
      revalidateOnFocus: false,
      revalidateOnReconnect: true,
      dedupingInterval: 60000,
      focusThrottleInterval: 300000,
      errorRetryCount: 3,
      errorRetryInterval: 5000,
    }
  )

  return {
    data,
    isLoading,
    isError: !!error,
    error,
    mutate,
  }
}
