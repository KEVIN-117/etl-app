'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts'
import { ScoreDistribution, StatsResponse } from '@/lib/types/stats'

export function ScoreDistributionChart() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<ScoreDistribution[]>>(
    '/stats/admissions/score-distribution'
  )

  if (isLoading) return <ChartSkeleton />
  if (isError || !data?.data) return <Card><CardContent className="pt-6">Error al cargar datos</CardContent></Card>

  return (
    <Card>
      <CardHeader>
        <CardTitle>Distribución de Puntajes</CardTitle>
        <CardDescription>Cantidad de estudiantes por rango de puntaje</CardDescription>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <BarChart data={data.data}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="score_range" />
            <YAxis />
            <Tooltip />
            <Legend />
            <Bar 
              dataKey="total" 
              fill="#10b981" 
              name="Cantidad de Estudiantes"
              radius={[8, 8, 0, 0]}
            />
          </BarChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
