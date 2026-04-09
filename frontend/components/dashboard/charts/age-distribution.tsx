'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { AreaChart, Area, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts'
import { AgeDistribution, StatsResponse } from '@/lib/types/stats'

export function AgeDistributionChart() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<AgeDistribution[]>>(
    '/stats/students/age-distribution'
  )

  if (isLoading) return <ChartSkeleton />
  if (isError || !data?.data) return <Card><CardContent className="pt-6">Error al cargar datos</CardContent></Card>

  const chartData = data.data.map(item => ({
    age: parseInt(item.age),
    total: item.total
  })).sort((a, b) => a.age - b.age)

  return (
    <Card>
      <CardHeader>
        <CardTitle>Distribución de Edades</CardTitle>
        <CardDescription>Estudiantes por rango de edad</CardDescription>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <AreaChart data={chartData}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="age" />
            <YAxis />
            <Tooltip />
            <Legend />
            <Area 
              type="monotone" 
              dataKey="total" 
              fill="#06b6d4" 
              stroke="#06b6d4"
              name="Cantidad de Estudiantes"
              fillOpacity={0.4}
            />
          </AreaChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
