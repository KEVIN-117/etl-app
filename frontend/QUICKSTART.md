# 🚀 Quick Start - Dashboard de Estadísticas

## ⚡ En 3 Pasos

### 1️⃣ Instalar dependencias
```bash
pnpm install
# o: npm install
```

### 2️⃣ Configurar URL de API
Crear archivo `.env.local` (o copiar desde `.env.example`):
```env
NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1
```

Cambiar `http://127.0.0.1:8000` por la URL de tu servidor de estadísticas.

### 3️⃣ Iniciar servidor
```bash
pnpm dev
# o: npm run dev
```

Abrir [http://localhost:3000](http://localhost:3000) ✅

---

## 📊 Lo que Verás

Un dashboard completo con:
- **10+ Gráficos** interactivos
- **Skeleton Loaders** mientras carga
- **Métricas clave** en tarjetas
- **Diseño responsive** para móvil y escritorio

---

## 🔧 Estructura Rápida

```
app/
  page.tsx              → Dashboard principal
  api/stats/            → API proxy routes

components/dashboard/
  charts/               → 10 componentes de gráficos
  header.tsx            → Encabezado
  key-metrics.tsx       → Tarjetas de métricas

hooks/
  use-fetch-stats.ts    → Hook de fetching con SWR

lib/
  axios-client.ts       → Cliente HTTP
  types/stats.ts        → Tipos TypeScript
  constants/api.ts      → Endpoints
```

---

## 📡 API Routes

El sistema automáticamente proxea todos los endpoints:

| Endpoint | Ruta |
|----------|------|
| `/stats/admissions/by-year` | `GET /api/stats/admissions/by-year` |
| `/stats/students/by-faculty?year=2025` | `GET /api/stats/students/by-faculty?year=2025` |
| `/stats/scholarships/type-distribution` | `GET /api/stats/scholarships/type-distribution` |

Ver `DASHBOARD_README.md` para lista completa.

---

## 🎨 Personalizar Colores

Editar colores en cada componente de gráfico:

```typescript
// components/dashboard/charts/admissions-by-year.tsx
<Line stroke="#3b82f6" /> // Cambiar este color
```

Colores sugeridos:
- Azul: `#3b82f6`
- Verde: `#10b981`
- Púrpura: `#8b5cf6`
- Naranja: `#f59e0b`
- Rojo: `#ef4444`
- Cian: `#06b6d4`
- Rosa: `#ec4899`

---

## 🆕 Agregar un Nuevo Gráfico

### Paso 1: Crear componente
```typescript
// components/dashboard/charts/mi-grafico.tsx
'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { ChartSkeleton } from '../chart-skeleton'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer } from 'recharts'

export function MiGrafico() {
  const { data, isLoading } = useFetchStats('/stats/mi-endpoint')
  
  if (isLoading) return <ChartSkeleton />
  
  return (
    <Card>
      <CardHeader>
        <CardTitle>Mi Gráfico</CardTitle>
      </CardHeader>
      <CardContent>
        <ResponsiveContainer width="100%" height={300}>
          <LineChart data={data?.data || []}>
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="key" />
            <YAxis />
            <Tooltip />
            <Line type="monotone" dataKey="value" stroke="#3b82f6" />
          </LineChart>
        </ResponsiveContainer>
      </CardContent>
    </Card>
  )
}
```

### Paso 2: Importar en dashboard
```typescript
// app/page.tsx
import { MiGrafico } from '@/components/dashboard/charts/mi-grafico'

export default function DashboardPage() {
  return (
    <section>
      <h2>Mi Sección</h2>
      <MiGrafico />
    </section>
  )
}
```

---

## ⚙️ Configuración Avanzada

### Cambiar intervalo de caché
```typescript
// hooks/use-fetch-stats.ts
const { data, error, isLoading } = useSWR(
  endpoint,
  fetcher,
  {
    dedupingInterval: 60000,  // ← Cambiar aquí
    focusThrottleInterval: 300000
  }
)
```

### Aumentar timeout
```typescript
// lib/axios-client.ts
export const apiClient = axios.create({
  timeout: 30000,  // ← En milisegundos
})
```

### Forzar refresco de datos
```typescript
'use client'
import { useFetchStats } from '@/hooks/use-fetch-stats'

export function MiComponente() {
  const { data, mutate } = useFetchStats('/stats/endpoint')
  
  const handleRefresh = async () => {
    await mutate()
  }
  
  return (
    <button onClick={handleRefresh}>
      Refrescar
    </button>
  )
}
```

---

## 🚨 Troubleshooting

**"Gráficos en blanco"**
- Abrir DevTools (F12)
- Ir a Network tab
- Buscar requests a `/api/stats/*`
- Ver si hay errores en Console

**"No se cargan los datos"**
- Verificar que `NEXT_PUBLIC_STATS_API_URL` está correcta
- Confirmar que el servidor en esa URL está running
- Revisar CORS (el proxy debería manejarlo)

**"Error 500 en ruta API"**
- Ver logs en terminal
- Confirmar endpoint existe en API externa
- Revisar parámetros de query

---

## 📚 Documentación Completa

- `DASHBOARD_README.md` - Documentación detallada
- `IMPLEMENTATION_GUIDE.md` - Guía técnica y arquitectura
- Code comentado en componentes

---

## 🎯 Próximos Pasos

1. ✅ Instalar y ejecutar
2. ✅ Ver dashboard en http://localhost:3000
3. ✅ Explorar componentes en `components/dashboard/charts/`
4. ✅ Agregar nuevos gráficos según necesidad
5. ✅ Customizar colores y estilos
6. ✅ Deployar a Vercel (un click)

---

## 💡 Tips

- Los gráficos cargan en paralelo (no se bloquean entre sí)
- Datos se cachean automáticamente por 60 segundos
- Mobile-friendly: funciona perfecto en celulares
- TypeScript previene errores: escribe con confianza

---

**¿Necesitas ayuda?** Revisar documentación completa en `DASHBOARD_README.md`
