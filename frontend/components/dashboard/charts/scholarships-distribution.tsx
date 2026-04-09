'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { PieChart, Pie, Cell, Legend, Tooltip, ResponsiveContainer } from 'recharts'
import { ScholarshipTypeDistribution, StatsResponse } from '@/lib/types/stats'

const COLORS = ['#f59e0b', '#ef4444', '#3b82f6']

export function ScholarshipsDistributionChart() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<ScholarshipTypeDistribution[]>>(
    '/stats/scholarships/type-distribution'
  )

  if (isLoading) return <ChartSkeleton />
  if (isError || !data?.data) return <Card><CardContent className="pt-6">Error al cargar datos</CardContent></Card>

  const chartData = data.data.map(item => ({
    name: item.type.charAt(0).toUpperCase() + item.type.slice(1),
    value: item.total
  }))

  return (
    <Card>
      <CardHeader>
        <CardTitle>Becas por Tipo</CardTitle>
        <CardDescription>Distribución de becas otorgadas</CardDescription>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <PieChart>
            <Pie
              data={chartData}
              cx="50%"
              cy="50%"
              labelLine={false}
              label={({ name, value }) => `${name}: ${value}`}
              outerRadius={100}
              fill="#8884d8"
              dataKey="value"
            >
              {chartData.map((entry, index) => (
                <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
              ))}
            </Pie>
            <Tooltip />
            <Legend />
          </PieChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
