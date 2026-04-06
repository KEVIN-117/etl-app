'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts'
import { GraduatesByModality, StatsResponse } from '@/lib/types/stats'

export function GraduatesByModalityChart() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<GraduatesByModality[]>>(
    '/stats/graduates/modality-title'
  )

  if (isLoading) return <ChartSkeleton />
  if (isError || !data?.data) return <Card><CardContent className="pt-6">Error al cargar datos</CardContent></Card>

  const chartData = data.data.map(item => ({
    name: item.modality_name.charAt(0).toUpperCase() + item.modality_name.slice(1),
    total: item.total_graduates
  }))

  return (
    <Card>
      <CardHeader>
        <CardTitle>Egresados por Modalidad</CardTitle>
        <CardDescription>Distribución de graduados según modalidad</CardDescription>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <BarChart data={chartData}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="name" />
            <YAxis />
            <Tooltip />
            <Legend />
            <Bar
              dataKey="total"
              fill="#ec4899"
              name="Egresados"
              radius={[8, 8, 0, 0]}
            />
          </BarChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
