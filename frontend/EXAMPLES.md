# 📋 Ejemplos de Uso y Prueba

## 1. Probando los Endpoints

### Usando cURL

```bash
# Admisiones por año
curl http://localhost:3000/api/stats/admissions/by-year

# Estudiantes por facultad (año 2025)
curl "http://localhost:3000/api/stats/students/by-faculty?year=2025"

# Distribución de becas
curl http://localhost:3000/api/stats/scholarships/type-distribution

# Estudiantes por edad
curl http://localhost:3000/api/stats/students/age-distribution
```

### Usando JavaScript en el navegador

```javascript
// En la consola del navegador (F12)

// Obtener datos de admisiones
fetch('/api/stats/admissions/by-year')
  .then(res => res.json())
  .then(data => console.log(data))

// Obtener estudiantes por facultad
fetch('/api/stats/students/by-faculty?year=2025')
  .then(res => res.json())
  .then(data => console.log(data))

// Con async/await
const data = await fetch('/api/stats/scholarships/type-distribution')
  .then(r => r.json())
console.log(data)
```

### Usando Axios (en código React)

```typescript
import axios from 'axios'

// Simple GET
axios.get('/api/stats/admissions/by-year')
  .then(res => console.log(res.data))
  .catch(err => console.error(err))

// Con parámetros
axios.get('/api/stats/students/by-faculty', {
  params: { year: 2025 }
}).then(res => console.log(res.data))
```

---

## 2. Hook useFetchStats

### Uso Básico

```typescript
'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { StatsResponse, AdmissionsByYear } from '@/lib/types/stats'

export function MiComponente() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<AdmissionsByYear[]>>(
    '/stats/admissions/by-year'
  )

  if (isLoading) return <div>Cargando...</div>
  if (isError) return <div>Error al cargar datos</div>

  return (
    <div>
      {data?.data?.map(item => (
        <div key={item.year}>
          {item.year}: {item.total_admissions}
        </div>
      ))}
    </div>
  )
}
```

### Con Parámetros

```typescript
'use client'

export function EstudiantesPorFacultad() {
  const { data, isLoading } = useFetchStats(
    '/stats/students/by-faculty',
    { year: '2025' }  // Parámetro de query
  )

  // ...
}
```

### Con Refresco Manual

```typescript
'use client'

export function ComponenteConRefresco() {
  const { data, mutate } = useFetchStats('/stats/endpoint')

  const handleRefresh = async () => {
    const newData = await mutate()
    console.log('Datos refrescados:', newData)
  }

  return (
    <div>
      <button onClick={handleRefresh}>
        Refrescar Datos
      </button>
      {/* Mostrar datos */}
    </div>
  )
}
```

---

## 3. Componentes de Gráficos

### Patrón Base para Nuevo Gráfico

```typescript
'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer } from 'recharts'
import { StatsResponse } from '@/lib/types/stats'

interface MiDato {
  label: string
  valor: number
}

export function MiGrafico() {
  const { data, isLoading, isError } = useFetchStats<StatsResponse<MiDato[]>>(
    '/stats/mi-endpoint'
  )

  if (isLoading) return <ChartSkeleton />
  if (isError || !data?.data) {
    return <Card><CardContent className="pt-6">Error al cargar</CardContent></Card>
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle>Mi Gráfico</CardTitle>
        <CardDescription>Descripción del gráfico</CardDescription>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <BarChart data={data.data}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="label" />
            <YAxis />
            <Tooltip />
            <Bar dataKey="valor" fill="#3b82f6" />
          </BarChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
```

### LineChart (Línea)

```typescript
<ResponsiveContainer width="100%" height={300}>
  <LineChart data={data.data}>
    <CartesianGrid strokeDasharray="3 3" />
    <XAxis dataKey="year" />
    <YAxis />
    <Tooltip />
    <Legend />
    <Line 
      type="monotone" 
      dataKey="total" 
      stroke="#3b82f6"
      dot={{ fill: '#3b82f6', r: 4 }}
    />
  </LineChart>
</ResponsiveContainer>
```

### BarChart (Barras)

```typescript
<ResponsiveContainer width="100%" height={300}>
  <BarChart data={data.data}>
    <CartesianGrid strokeDasharray="3 3" />
    <XAxis dataKey="name" />
    <YAxis />
    <Tooltip />
    <Bar dataKey="total" fill="#10b981" radius={[8, 8, 0, 0]} />
  </BarChart>
</ResponsiveContainer>
```

### PieChart (Pastel)

```typescript
const COLORS = ['#3b82f6', '#10b981', '#f59e0b']

<ResponsiveContainer width="100%" height={300}>
  <PieChart>
    <Pie
      data={data.data}
      cx="50%"
      cy="50%"
      labelLine={false}
      label={({ name, value }) => `${name}: ${value}`}
      outerRadius={100}
      dataKey="total"
    >
      {data.data.map((entry, index) => (
        <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
      ))}
    </Pie>
    <Tooltip />
    <Legend />
  </PieChart>
</ResponsiveContainer>
```

### AreaChart (Área)

```typescript
<ResponsiveContainer width="100%" height={300}>
  <AreaChart data={data.data}>
    <CartesianGrid strokeDasharray="3 3" />
    <XAxis dataKey="age" />
    <YAxis />
    <Tooltip />
    <Area 
      type="monotone" 
      dataKey="total" 
      fill="#06b6d4"
      stroke="#06b6d4"
      fillOpacity={0.4}
    />
  </AreaChart>
</ResponsiveContainer>
```

---

## 4. Componentes UI

### StatCard

```typescript
import { StatCard } from '@/components/dashboard/stat-card'

<StatCard
  title="Total de Estudiantes"
  value={1234}
  description="Enrolados en 2025"
  icon="👥"
  isLoading={false}
/>
```

### ChartSkeleton

```typescript
import { ChartSkeleton } from '@/components/dashboard/chart-skeleton'

<ChartSkeleton /> // Mientras carga el gráfico
```

---

## 5. Tipado con TypeScript

### Definir Nuevo Tipo

```typescript
// lib/types/stats.ts

export interface MiEstadistica {
  id: number
  nombre: string
  cantidad: number
}

export interface StatsResponse<T> {
  data: T
  meta: {
    as_of: string
    freshness_seconds: number
    source: string
  }
}
```

### Usar en Componente

```typescript
'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { StatsResponse, MiEstadistica } from '@/lib/types/stats'

export function MiComponente() {
  // TypeScript ahora entiende la estructura
  const { data } = useFetchStats<StatsResponse<MiEstadistica[]>>(
    '/stats/mi-endpoint'
  )

  // ✅ TypeScript autocomplete: data.data, data.meta, etc
  return (
    <div>
      {data?.data?.map(item => (
        <div key={item.id}>{item.nombre}: {item.cantidad}</div>
      ))}
    </div>
  )
}
```

---

## 6. Manejo de Errores

### Try/Catch

```typescript
'use client'

export function MiComponente() {
  const [error, setError] = useState<string | null>(null)

  const handleFetch = async () => {
    try {
      const res = await fetch('/api/stats/endpoint')
      if (!res.ok) throw new Error('HTTP error')
      const data = await res.json()
      console.log(data)
    } catch (err) {
      setError(err instanceof Error ? err.message : 'Error desconocido')
    }
  }

  return (
    <div>
      {error && <div className="text-red-500">{error}</div>}
      <button onClick={handleFetch}>Cargar</button>
    </div>
  )
}
```

### Error Boundary

```typescript
'use client'

import { ReactNode } from 'react'

interface Props {
  children: ReactNode
}

export class ErrorBoundary extends React.Component<Props> {
  state = { hasError: false }

  static getDerivedStateFromError() {
    return { hasError: true }
  }

  render() {
    if (this.state.hasError) {
      return <div>Error al cargar el gráfico</div>
    }
    return this.props.children
  }
}
```

---

## 7. Pruebas (Testing)

### Test con Jest y React Testing Library

```typescript
import { render, screen } from '@testing-library/react'
import { MiGrafico } from '@/components/dashboard/charts/mi-grafico'

// Mock del hook
jest.mock('@/hooks/use-fetch-stats', () => ({
  useFetchStats: () => ({
    data: {
      data: [
        { year: 2023, total: 100 },
        { year: 2024, total: 150 },
      ]
    },
    isLoading: false,
    isError: false
  })
}))

describe('MiGrafico', () => {
  it('renderiza correctamente', () => {
    render(<MiGrafico />)
    expect(screen.getByText('Mi Gráfico')).toBeInTheDocument()
  })

  it('muestra los datos', () => {
    render(<MiGrafico />)
    // Verificar que el gráfico se renderizó
    expect(screen.getByRole('img', { hidden: true })).toBeInTheDocument()
  })
})
```

---

## 8. Performance Tips

### Prefetching de Datos

```typescript
'use client'

import { useEffect } from 'react'
import { apiClient } from '@/lib/axios-client'

export function PrefetchData() {
  useEffect(() => {
    // Prefetch datos en background
    apiClient.get('/stats/admissions/by-year').catch(console.error)
  }, [])

  return null
}

// Usar en root layout o página principal
```

### Lazy Loading de Componentes

```typescript
import dynamic from 'next/dynamic'

const MiGraficoLazy = dynamic(
  () => import('@/components/dashboard/charts/mi-grafico').then(m => ({ default: m.MiGrafico })),
  { 
    loading: () => <div>Cargando gráfico...</div>,
    ssr: false
  }
)

export function Dashboard() {
  return <MiGraficoLazy />
}
```

---

## 9. Recursos Útiles

### Documentación Oficial
- [Recharts Docs](https://recharts.org)
- [SWR Docs](https://swr.vercel.app)
- [Next.js Docs](https://nextjs.org/docs)
- [Axios Docs](https://axios-http.com)

### Comunidad
- [Vercel Discussions](https://github.com/vercel/next.js/discussions)
- [React Discord](https://discord.gg/react)

---

## 10. Casos de Uso Comunes

### Refresco Automático

```typescript
'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { useEffect } from 'react'

export function AutoRefresh() {
  const { mutate } = useFetchStats('/stats/endpoint')

  useEffect(() => {
    // Refrescar cada 5 minutos
    const interval = setInterval(() => {
      mutate()
    }, 5 * 60 * 1000)

    return () => clearInterval(interval)
  }, [mutate])

  return <div>{/* Contenido */}</div>
}
```

### Exportar Datos a CSV

```typescript
'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'

export function ExportButton() {
  const { data } = useFetchStats('/stats/endpoint')

  const handleExport = () => {
    if (!data?.data) return

    const csv = data.data
      .map((item: any) => Object.values(item).join(','))
      .join('\n')

    const blob = new Blob([csv], { type: 'text/csv' })
    const url = URL.createObjectURL(blob)
    const a = document.createElement('a')
    a.href = url
    a.download = 'datos.csv'
    a.click()
  }

  return <button onClick={handleExport}>Descargar CSV</button>
}
```

### Filtrar por Año

```typescript
'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { useState } from 'react'

export function ConFiltroDeAño() {
  const [year, setYear] = useState('2025')
  const { data } = useFetchStats('/stats/students/by-faculty', { year })

  return (
    <div>
      <select value={year} onChange={e => setYear(e.target.value)}>
        <option value="2023">2023</option>
        <option value="2024">2024</option>
        <option value="2025">2025</option>
      </select>
      {/* Mostrar datos filtrados */}
    </div>
  )
}
```

---

**¿Necesitas más ejemplos?** Revisar el código fuente en `/components/dashboard/charts/`
