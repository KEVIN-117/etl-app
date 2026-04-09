'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts'
import { AverageScore, StatsResponse } from '@/lib/types/stats'

export function AverageScoresChart() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<AverageScore[]>>(
    '/stats/admissions/score-average'
  )

  if (isLoading) return <ChartSkeleton />
  if (isError || !data?.data) return <Card><CardContent className="pt-6">Error al cargar datos</CardContent></Card>

  const chartData = data.data.map(item => ({
    year: item.year,
    average_score: parseFloat(item.average_score)
  }))

  return (
    <Card>
      <CardHeader>
        <CardTitle>Puntajes Promedio</CardTitle>
        <CardDescription>Promedio de admisión por año académico</CardDescription>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <LineChart data={chartData}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="year" />
            <YAxis domain={[40, 60]} />
            <Tooltip formatter={(value) => value.toFixed(2)} />
            <Legend />
            <Line 
              type="monotone" 
              dataKey="average_score" 
              stroke="#a855f7" 
              name="Promedio"
              dot={{ fill: '#a855f7', r: 4 }}
            />
          </LineChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
