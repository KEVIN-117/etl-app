# Dashboard de Estadísticas Universitarias

Sistema completo de visualización y análisis de datos institucionales para universidades.

## 🚀 Características

- **Dashboard Interactivo**: Múltiples gráficos en tiempo real con Recharts
- **API Routes Proxy**: Proxy seguro con Next.js 16 para los endpoints
- **SWR Caching**: Cacheo inteligente de datos con sincronización
- **Skeleton Loaders**: Placeholders elegantes durante la carga de datos
- **Responsive Design**: Interfaz adaptable para todos los dispositivos
- **TypeScript**: Tipado fuerte en toda la aplicación

## 📊 Secciones del Dashboard

### Métricas Clave
- Total de becas otorgadas
- Porcentaje de cobertura de becas
- Registros activos por año

### Admisiones
- Evolución de admisiones por año (Gráfico de línea)
- Promedio de puntajes por año (Gráfico de línea)
- Distribución de puntajes en rangos (Gráfico de barras)
- Estudiantes por facultad (Gráfico horizontal)

### Estudiantes
- Distribución de edades (Gráfico de área)
- Becas por tipo (Gráfico circular)

### Registros y Egresados
- Evolución de registros por año (Gráfico de línea)
- Tipos de inscripción (Gráfico circular)
- Egresados por modalidad (Gráfico de barras)

## 🛠️ Instalación

### Requisitos
- Node.js 18+
- npm o pnpm

### Pasos

1. **Clonar o descargar el proyecto**
```bash
# Si está en v0.app, descargar el ZIP
```

2. **Instalar dependencias**
```bash
pnpm install
# o
npm install
```

3. **Configurar variables de entorno**
Editar `.env.local`:
```env
NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1
```

Cambiar la URL según sea necesario. Por defecto apunta a `localhost:8000`.

4. **Ejecutar en desarrollo**
```bash
pnpm dev
# o
npm run dev
```

Abrir [http://localhost:3000](http://localhost:3000) en el navegador.

## 📁 Estructura de Archivos

```
/app
  /api/stats          # API routes proxy
    /[...slug]/route.ts  # Captura todas las rutas de stats
    /proxy.ts            # Lógica de proxy compartida
  /page.tsx           # Página principal del dashboard

/components
  /dashboard
    /charts           # Componentes de gráficos individuales
      /admissions-by-year.tsx
      /score-distribution.tsx
      /students-by-faculty.tsx
      /age-distribution.tsx
      /scholarships-distribution.tsx
      /graduates-modality.tsx
      /registrations-by-year.tsx
      /enrollment-types.tsx
      /average-scores.tsx
    /chart-skeleton.tsx  # Loaders para gráficos
    /header.tsx          # Encabezado del dashboard
    /key-metrics.tsx     # Tarjetas de métricas principales
    /stat-card.tsx       # Componente de tarjeta individual

/hooks
  /use-fetch-stats.ts  # Hook SWR personalizado

/lib
  /axios-client.ts     # Configuración de Axios
  /constants/
    /api.ts            # Constantes de endpoints
  /types/
    /stats.ts          # Tipos TypeScript para datos
```

## 🔄 Flujo de Datos

```
Dashboard Component
    ↓
useFetchStats Hook (SWR)
    ↓
/api/stats/[...slug] Route Handler
    ↓
fetchStatsData (Proxy)
    ↓
External API (http://127.0.0.1:8000)
    ↓
Recharts Components
```

## 📡 API Routes

Todos los endpoints están disponibles a través de `/api/stats/`:

### Ejemplos
- `GET /api/stats/admissions/by-year`
- `GET /api/stats/students/by-faculty?year=2025`
- `GET /api/stats/scholarships/type-distribution`

El proxy automáticamente:
- Enruta las solicitudes al servidor externo
- Aplica caché HTTP (3600s con SWR)
- Maneja errores y reintentos
- Tipifica las respuestas

## 🎨 Personalización

### Cambiar colores
Editar los colores en los componentes de gráficos:
```tsx
<Line stroke="#3b82f6" /> // Azul
<Bar fill="#10b981" /> // Verde
<Area fill="#06b6d4" /> // Cian
```

### Agregar nuevos gráficos
1. Crear componente en `/components/dashboard/charts/`
2. Usar `useFetchStats` hook con endpoint correcto
3. Importar en `/app/page.tsx`
4. Agregar al layout principal

### Modificar formato de datos
Editar tipos en `/lib/types/stats.ts` según respuesta de API.

## 🚀 Deployment en Vercel

1. Conectar repositorio GitHub a Vercel
2. Configurar variables de entorno:
   ```
   NEXT_PUBLIC_STATS_API_URL=https://tu-api.com/api/v1
   ```
3. Deploy automático en cada push

## 📝 Notas Importantes

- Los datos se cachean automáticamente por SWR para mejor performance
- Los placeholders (skeletons) aparecen mientras se cargan los datos
- El sistema es escalable: agregar nuevos gráficos es trivial
- TypeScript previene errores en tiempo de desarrollo
- Respeta los límites de rate limiting del API externo

## 🐛 Troubleshooting

**Los gráficos no cargan:**
1. Verificar que la API externa está corriendo en la URL configurada
2. Revisar la consola del navegador para errores
3. Confirmar que `NEXT_PUBLIC_STATS_API_URL` es correcta

**CORS errors:**
El proxy en Next.js maneja CORS automáticamente. Si persisten los errores, verificar la configuración del servidor externo.

**Datos desactualizados:**
SWR cachea por 60 segundos. Hacer click en el gráfico o actualizar la página para refrescar.

## 📚 Recursos

- [Next.js 16 Docs](https://nextjs.org)
- [Recharts](https://recharts.org)
- [SWR](https://swr.vercel.app)
- [Axios](https://axios-http.com)
- [shadcn/ui](https://ui.shadcn.com)

## 📄 Licencia

Este proyecto fue generado con v0.app

---

**Última actualización:** Abril 2026
