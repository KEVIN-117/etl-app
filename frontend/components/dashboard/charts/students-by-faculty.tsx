'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts'
import { StudentsByFaculty, StatsResponse } from '@/lib/types/stats'


const dataTemp = [
  { name: 'Ingeniería', total: 100, fullName: 'Facultad de Ingeniería' },
  { name: 'Ciencias', total: 200, fullName: 'Facultad de Ciencias' },
  { name: 'Humanidades', total: 300, fullName: 'Facultad de Humanidades' },
  { name: 'Ciencias Sociales', total: 400, fullName: 'Facultad de Ciencias Sociales' },
  { name: 'Ciencias de la Salud', total: 500, fullName: 'Facultad de Ciencias de la Salud' },
  { name: 'Ciencias Económicas', total: 600, fullName: 'Facultad de Ciencias Económicas' },
  { name: 'Ciencias Jurídicas', total: 700, fullName: 'Facultad de Ciencias Jurídicas' },
  { name: 'Ciencias de la Educación', total: 800, fullName: 'Facultad de Ciencias de la Educación' },
  { name: 'Ciencias de la Comunicación', total: 900, fullName: 'Facultad de Ciencias de la Comunicación' },
  { name: 'Ciencias de la Computación', total: 1000, fullName: 'Facultad de Ciencias de la Computación' },
]
export function StudentsByFacultyChart() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<StudentsByFaculty[]>>(
    '/stats/students/by-faculty',
    { year: '2025' }
  )

  if (isLoading) return <ChartSkeleton />
  if (isError || !data?.data) return <Card><CardContent className="pt-6">Error al cargar datos</CardContent></Card>

  const chartData = data.data.map(item => ({
    name: item.name.replace('Facultad de ', '').substring(0, 15),
    total: item.total,
    fullName: item.name
  }))

  // chartData = [...chartData, ...dataTemp]

  return (
    <Card>
      <CardHeader>
        <CardTitle>Estudiantes por Facultad (2025)</CardTitle>
        <CardDescription>Distribución de estudiantes activos</CardDescription>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <BarChart data={chartData} layout="vertical">
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis type="number" />
            <YAxis dataKey="name" type="category" width={150} />
            <Tooltip />
            <Legend />
            <Bar
              dataKey="total"
              fill="#8b5cf6"
              name="Cantidad"
              radius={[0, 8, 8, 0]}
            />
          </BarChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
