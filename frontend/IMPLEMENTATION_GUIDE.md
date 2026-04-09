# Guía Técnica de Implementación

## Arquitectura del Dashboard

### Tecnologías Utilizadas

```
Frontend:
├── Next.js 16 (App Router)
├── React 19
├── TypeScript
├── Recharts (Gráficos)
├── shadcn/ui (Componentes UI)
├── Axios (HTTP Client)
├── SWR (Data Fetching & Caching)
└── Tailwind CSS

Backend (Proxy):
├── Next.js API Routes
└── Axios (para consumir API externa)
```

## Flujo de Solicitudes

### 1. Cliente → API Routes (Proxy)
```
Browser Component
    ↓
GET /api/stats/[endpoint]
    ↓
Next.js Route Handler ([...slug]/route.ts)
```

### 2. API Routes → API Externa
```
Route Handler
    ↓
fetchStatsData() en proxy.ts
    ↓
Axios GET → http://127.0.0.1:8000/api/v1/[endpoint]
    ↓
Retorna JSON con caché headers
```

### 3. Caching Inteligente
```
Respuesta HTTP:
    Cache-Control: public, s-maxage=3600, stale-while-revalidate=86400

SWR Hook:
    - Deduplicación de 60 segundos
    - Reintentos automáticos (3 intentos)
    - Revalidación en reconexión
    - Sin revalidación al perder focus
```

## Componentes Principales

### useFetchStats Hook
```typescript
const { data, isLoading, isError, error, mutate } = useFetchStats<T>(
  endpoint,
  params // opcional: { year: '2025' }
)
```

**Características:**
- Tipado con generics
- Manejo automático de errores
- Retry exponencial
- Deduplicación de solicitudes

### Componentes de Gráficos
Cada gráfico sigue el patrón:
1. Carga datos con `useFetchStats`
2. Muestra `ChartSkeleton` mientras carga
3. Renderiza gráfico con Recharts
4. Maneja errores con fallback

### StatCard
Tarjeta de métrica con:
- Título y valor
- Descripción opcional
- Ícono opcional
- Skeleton loader

## Configuración de Endpoints

### Estructura de API Routes
```
/app/api/stats/
├── proxy.ts                          # Lógica compartida
├── [endpoint]/route.ts              # Rutas específicas (alternativo)
└── [...slug]/route.ts               # Ruta dinámica general (recomendado)
```

### Patrón de Ruta Dinámica
```typescript
// Captura: /api/stats/admissions/by-year
// Slug: ['admissions', 'by-year']
// Endpoint: /stats/admissions/by-year
```

## Optimizaciones Implementadas

### 1. Caching Multi-nivel
```
Browser Cache (SWR)
    ↓
HTTP Cache (s-maxage)
    ↓
CDN Cache (si está configurado)
    ↓
API Server
```

### 2. Lazy Loading
- Skeleton loaders mientras carga
- Componentes se renderizam de forma independiente
- No hay bloqueos entre gráficos

### 3. Deduplicación
- SWR agrupa solicitudes idénticas dentro de 60 segundos
- Reduce carga de servidor
- Mejora experience del usuario

### 4. Error Handling
- Reintentos automáticos con backoff
- Fallback graceful cuando falla
- Mensajes de error claros

## Escalabilidad

### Agregar Nuevo Gráfico
1. **Crear componente:**
```typescript
// /components/dashboard/charts/new-chart.tsx
'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { Card } from '@/components/ui/card'

export function NewChart() {
  const { data, isLoading } = useFetchStats<T>('/stats/new-endpoint')
  
  if (isLoading) return <ChartSkeleton />
  
  return (
    <Card>
      {/* Gráfico con Recharts */}
    </Card>
  )
}
```

2. **Importar en dashboard:**
```typescript
// /app/page.tsx
import { NewChart } from '@/components/dashboard/charts/new-chart'

export default function Dashboard() {
  return (
    <section>
      <h2>Sección Nueva</h2>
      <NewChart />
    </section>
  )
}
```

### Agregar Nuevo Endpoint
El sistema automáticamente:
- Crea ruta `/api/stats/nuevo/endpoint`
- Proxea a `http://127.0.0.1:8000/api/v1/nuevo/endpoint`
- Aplica caché y reintentos

## Rendimiento

### Métricas Clave
```
Time to First Byte (TTFB): ~100-200ms (depende API)
First Contentful Paint (FCP): ~1-2s
Largest Contentful Paint (LCP): ~2-3s
Cumulative Layout Shift (CLS): <0.1
```

### Optimizaciones Potenciales
1. **Prefetching:** Cargar datos en background
2. **Streaming:** Usar React Server Components
3. **Image Optimization:** Optimizar assets
4. **Bundle Splitting:** Separar chunks por ruta

## Monitoreo

### Errores
```typescript
// Los errores se loguean en:
// - Console del navegador
// - Network tab del DevTools
// - Servidor (si está configurado)
```

### Métricas de Performance
```typescript
// Usando Web Vitals
import { getCLS, getFID, getFCP, getLCP, getTTFB } from 'web-vitals'

getCLS(console.log)
getFID(console.log)
getFCP(console.log)
getLCP(console.log)
getTTFB(console.log)
```

## Deployment

### Vercel (Recomendado)
```bash
# Conectar repositorio
vercel link

# Configurar variables
vercel env add NEXT_PUBLIC_STATS_API_URL

# Deploy
vercel deploy
```

### Self-Hosted
```bash
# Build
npm run build

# Start
npm run start
```

### Docker
```dockerfile
FROM node:18-alpine
WORKDIR /app
COPY . .
RUN npm ci
RUN npm run build
CMD ["npm", "start"]
```

## Troubleshooting

### Gráficos no cargan
1. Verificar `/api/stats/...` en Network tab
2. Revisar status code (debe ser 200)
3. Verificar `NEXT_PUBLIC_STATS_API_URL` correcta
4. Confirmar que API externa está running

### Datos desactualizados
```typescript
// Forzar revalidación
const { mutate } = useFetchStats('/endpoint')
mutate() // Refetch datos
```

### CORS Issues
El proxy en Next.js maneja CORS automáticamente:
```typescript
// Client solo habla con /api/stats/*
// El servidor maneja la comunicación con API externa
```

### Performance lento
1. Revisar Network tab para requests lentas
2. Implementar prefetching
3. Aumentar `s-maxage` en caché
4. Optimizar API externa

## Testing

### Prueba de componentes
```typescript
// Usando SWR mock
jest.mock('swr', () => ({
  __esModule: true,
  default: () => ({
    data: mockData,
    isLoading: false,
    error: null
  })
}))
```

### Prueba de API Routes
```typescript
// Usando @testing-library/react
test('fetches data correctly', async () => {
  const response = await fetch('/api/stats/endpoint')
  expect(response.status).toBe(200)
})
```

## Seguridad

### Implementado
- ✅ Validación de tipos con TypeScript
- ✅ Timeout de 30s en requests
- ✅ Error boundaries en componentes
- ✅ Sanitización de URLs

### Recomendaciones
1. Agregar rate limiting en API Routes
2. Implementar autenticación si es necesario
3. Validar origen de requests (CORS)
4. Cifrar datos sensibles en tránsito (HTTPS)

## Conclusión

El dashboard está optimizado para:
- ✅ Rendimiento máximo
- ✅ Escalabilidad horizontal
- ✅ Experiencia de usuario fluida
- ✅ Mantenibilidad a largo plazo

Cualquier pregunta o mejora, revisar el código fuente y DASHBOARD_README.md.
