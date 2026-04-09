# 📊 Dashboard de Estadísticas Universitarias

> Sistema completo de visualización de datos institucionales con gráficos interactivos, API proxy, caching inteligente y diseño responsive.

[![Next.js 16](https://img.shields.io/badge/Next.js-16-black?logo=next.js)](https://nextjs.org)
[![React 19](https://img.shields.io/badge/React-19-blue?logo=react)](https://react.dev)
[![TypeScript](https://img.shields.io/badge/TypeScript-5.7-blue?logo=typescript)](https://typescriptlang.org)
[![Recharts](https://img.shields.io/badge/Recharts-2.15-orange)](https://recharts.org)
[![License](https://img.shields.io/badge/License-MIT-green)]

## 🎯 Características

- **10+ Gráficos Interactivos** - LineChart, BarChart, PieChart, AreaChart
- **API Proxy Seguro** - Next.js 16 API Routes con Axios
- **Caching Multinivel** - SWR + HTTP Cache para máximo rendimiento
- **Skeleton Loaders** - UX mejorada mientras carga
- **Type-Safe** - TypeScript en todo el proyecto
- **Responsive Design** - Desktop, tablet y mobile
- **Documentación Completa** - 1,300+ líneas de guides y ejemplos
- **Listo para Producción** - Best practices implementadas

## 🚀 Quick Start

### Instalación (3 pasos)

```bash
# 1. Instalar dependencias
pnpm install

# 2. Configurar variables
cp .env.example .env.local
# Editar .env.local: NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1

# 3. Ejecutar
pnpm dev
```

Abrir [http://localhost:3000](http://localhost:3000) ✨

## 📖 Documentación

| Documento | Contenido |
|-----------|-----------|
| **[QUICKSTART.md](./QUICKSTART.md)** | Inicio rápido en 3 pasos |
| **[DASHBOARD_README.md](./DASHBOARD_README.md)** | Documentación completa |
| **[IMPLEMENTATION_GUIDE.md](./IMPLEMENTATION_GUIDE.md)** | Guía técnica y arquitectura |
| **[EXAMPLES.md](./EXAMPLES.md)** | +50 ejemplos de código |
| **[ENVIRONMENT_SETUP.md](./ENVIRONMENT_SETUP.md)** | Configuración de variables |
| **[VERIFICATION_CHECKLIST.md](./VERIFICATION_CHECKLIST.md)** | Checklist de verificación |
| **[PROJECT_SUMMARY.md](./PROJECT_SUMMARY.md)** | Resumen ejecutivo |

## 📊 Dashboard

```
┌─────────────────────────────────────────┐
│        🎓 StatsPortal Dashboard         │
├─────────────────────────────────────────┤
│  Métricas Clave (3 tarjetas)            │
├─────────────────────────────────────────┤
│  ADMISIONES                             │
│  ├─ Admisiones por Año       (Line)    │
│  ├─ Puntajes Promedio        (Line)    │
│  ├─ Distribución de Puntajes (Bar)     │
│  └─ Estudiantes por Facultad (HBar)    │
├─────────────────────────────────────────┤
│  ESTUDIANTES                            │
│  ├─ Distribución de Edades   (Area)    │
│  └─ Becas por Tipo           (Pie)     │
├─────────────────────────────────────────┤
│  REGISTROS & EGRESADOS                  │
│  ├─ Registros por Año        (Line)    │
│  ├─ Tipos de Inscripción     (Pie)     │
│  └─ Egresados por Modalidad  (Bar)     │
└─────────────────────────────────────────┘
```

## 🔄 Flujo de Datos

```
Browser Client
    ↓
useFetchStats Hook (SWR)
    ↓
GET /api/stats/[endpoint]
    ↓
Route Handler (Next.js 16)
    ↓
fetchStatsData (Axios Proxy)
    ↓
External API (127.0.0.1:8000)
    ↓
Recharts Components
```

## 📁 Estructura

```
/app
  /api/stats/
    ├── proxy.ts                    # Lógica proxy
    └── [...slug]/route.ts          # Rutas dinámicas

/components/dashboard/
  ├── header.tsx                    # Encabezado
  ├── key-metrics.tsx               # Tarjetas de métricas
  ├── stat-card.tsx                 # Tarjeta individual
  ├── chart-skeleton.tsx            # Loaders
  └── charts/                       # 10 gráficos

/hooks
  └── use-fetch-stats.ts            # Hook SWR

/lib
  ├── axios-client.ts               # Config Axios
  ├── types/stats.ts                # Tipos TS
  └── constants/api.ts              # Endpoints
```

## 🔧 Configuración

### Variables de Entorno

```env
# .env.local (Desarrollo)
NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1

# Vercel (Producción)
NEXT_PUBLIC_STATS_API_URL=https://api.universidad.edu/api/v1
```

Ver [ENVIRONMENT_SETUP.md](./ENVIRONMENT_SETUP.md) para más opciones.

## 🛠️ Tecnologías

| Componente | Versión |
|-----------|---------|
| **Next.js** | 16.2.0 |
| **React** | 19 |
| **TypeScript** | 5.7 |
| **Recharts** | 2.15.0 |
| **Axios** | 1.6.5 |
| **SWR** | 2.2.5 |
| **shadcn/ui** | Latest |
| **Tailwind CSS** | 4.2.0 |

## 📡 Endpoints Soportados

Todos estos endpoints funcionan automáticamente:

### Admisiones
- `GET /api/stats/admissions/by-year`
- `GET /api/stats/admissions/score-average`
- `GET /api/stats/admissions/score-distribution`

### Estudiantes
- `GET /api/stats/students/by-faculty?year=2025`
- `GET /api/stats/students/age-distribution`

### Registros
- `GET /api/stats/registrations/by-year`
- `GET /api/stats/registrations/by-enrollment-type`

### Becas
- `GET /api/stats/scholarships/amount`
- `GET /api/stats/scholarships/type-distribution`

### Egresados
- `GET /api/stats/graduates/modality-title`

Ver [DASHBOARD_README.md](./DASHBOARD_README.md) para lista completa.

## ⚡ Optimizaciones

### Performance
- ✅ Caching multinivel (HTTP + SWR)
- ✅ Deduplicación de requests
- ✅ Skeleton loaders (mejor UX)
- ✅ Componentes independientes

### Escalabilidad
- ✅ Arquitectura modular
- ✅ Hook genérico para cualquier endpoint
- ✅ Fácil agregar nuevos gráficos
- ✅ Tipos compartidos

### Mantenibilidad
- ✅ Código bien documentado
- ✅ Patrones consistentes
- ✅ Error handling robusto
- ✅ Test utilities incluidas

## 🚀 Deployment

### Vercel (Recomendado)
```bash
vercel deploy
# O conectar Git y deploy automático
```

### Docker
```bash
docker build -t dashboard .
docker run -p 3000:3000 dashboard
```

### Standalone
```bash
pnpm build
pnpm start
```

## 🔍 Verificación

Usar [VERIFICATION_CHECKLIST.md](./VERIFICATION_CHECKLIST.md) para validar que todo funciona correctamente.

## 📚 Ejemplos

Ver [EXAMPLES.md](./EXAMPLES.md) para:
- Uso del hook `useFetchStats`
- Crear nuevos gráficos
- Manejo de errores
- Testing
- +50 ejemplos más

## 🎨 Personalización

### Cambiar colores

Editar en cada componente de gráfico:
```tsx
<Line stroke="#3b82f6" />  // Cambiar color
```

Colores sugeridos:
- Azul: `#3b82f6`
- Verde: `#10b981`
- Púrpura: `#8b5cf6`
- Naranja: `#f59e0b`

### Agregar nuevo gráfico

1. Crear componente en `/components/dashboard/charts/`
2. Usar hook `useFetchStats`
3. Importar en `/app/page.tsx`

Ver [IMPLEMENTATION_GUIDE.md](./IMPLEMENTATION_GUIDE.md) para detalles.

## 🐛 Troubleshooting

### Gráficos no cargan
1. Verificar que API está en `http://127.0.0.1:8000`
2. Revisar Network tab en DevTools
3. Ver console para errores

### Error de conexión
1. Confirmar `NEXT_PUBLIC_STATS_API_URL` correcta
2. Verificar que API externa está corriendo
3. Revisar CORS en servidor API

Ver [ENVIRONMENT_SETUP.md](./ENVIRONMENT_SETUP.md) para soluciones completas.

## 📝 License

MIT © 2026

## 🤝 Contribuciones

Este proyecto fue generado con [v0.app](https://v0.app) por Vercel.

---

## 📞 Soporte

- 📖 Revisar documentación en directorio raíz
- 💡 Ver ejemplos en [EXAMPLES.md](./EXAMPLES.md)
- 🔍 Usar checklist en [VERIFICATION_CHECKLIST.md](./VERIFICATION_CHECKLIST.md)

---

**Status:** ✅ Production Ready

**Última actualización:** Abril 2026

**Versión:** 1.0.0

¡Disfruta tu dashboard! 🎉
