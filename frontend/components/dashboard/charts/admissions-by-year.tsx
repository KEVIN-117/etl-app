'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts'
import { AdmissionsByYear, StatsResponse } from '@/lib/types/stats'

export function AdmissionsByYearChart() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<AdmissionsByYear[]>>(
    '/stats/admissions/by-year'
  )

  if (isLoading) return <ChartSkeleton />
  if (isError || !data?.data) return <Card><CardContent className="pt-6">Error al cargar datos</CardContent></Card>

  return (
    <Card>
      <CardHeader>
        <CardTitle>Admisiones por Año</CardTitle>
        <CardDescription>Evolución de admisiones desde 1999</CardDescription>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <LineChart data={data.data}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="year" />
            <YAxis />
            <Tooltip />
            <Legend />
            <Line 
              type="monotone" 
              dataKey="total_admissions" 
              stroke="#3b82f6" 
              name="Total Admisiones"
              dot={{ fill: '#3b82f6', r: 4 }}
            />
          </LineChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
