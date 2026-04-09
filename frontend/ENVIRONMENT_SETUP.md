# 🔧 Configuración de Variables de Entorno

## Overview

Las variables de entorno controlan cómo el dashboard se conecta a tu API de estadísticas.

## Variables Requeridas

### `NEXT_PUBLIC_STATS_API_URL`

**Tipo:** `string` (debe ser una URL válida)  
**Requerida:** Sí  
**Default:** `http://127.0.0.1:8000/api/v1`  
**Ejemplo:** `http://127.0.0.1:8000/api/v1`

URL base de la API de estadísticas externa.

**Formato:**
```
NEXT_PUBLIC_STATS_API_URL=http://HOST:PORT/api/v1
```

**Ejemplos válidos:**
```env
# Desarrollo local
NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1
NEXT_PUBLIC_STATS_API_URL=http://localhost:8000/api/v1

# Producción
NEXT_PUBLIC_STATS_API_URL=https://api.universidad.edu/api/v1
NEXT_PUBLIC_STATS_API_URL=https://stats.ejemplo.com/api/v1

# Con puertos personalizados
NEXT_PUBLIC_STATS_API_URL=http://192.168.1.100:9000/api/v1

# Con subdominio
NEXT_PUBLIC_STATS_API_URL=https://estadisticas.universidad.edu/api/v1
```

---

## Configuración por Entorno

### 🏠 Desarrollo Local

Crear `.env.local`:

```env
# API en localhost
NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1
```

**Verificación:**
```bash
curl http://127.0.0.1:8000/api/v1/stats/admissions/by-year
# Debe retornar JSON válido
```

### 🏢 Staging

Crear `.env.staging.local`:

```env
# API en servidor staging
NEXT_PUBLIC_STATS_API_URL=https://staging-api.universidad.edu/api/v1
```

**Ejecutar:**
```bash
NODE_ENV=staging pnpm dev
```

### 🚀 Producción (Vercel)

En dashboard de Vercel:

1. Ir a **Settings → Environment Variables**
2. Agregar nueva variable:
   ```
   Name: NEXT_PUBLIC_STATS_API_URL
   Value: https://api.universidad.edu/api/v1
   Environments: Production
   ```
3. Deploy automáticamente

O vía CLI:
```bash
vercel env add NEXT_PUBLIC_STATS_API_URL
# Ingresar: https://api.universidad.edu/api/v1
```

---

## Archivos de Configuración

### `.env.local` (Desarrollo)

```env
# Variables para desarrollo local
NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1
```

**Nota:** `.env.local` NO debe commitearse a Git. Está en `.gitignore`.

### `.env.example` (Template)

```env
# Copiar este archivo a .env.local y completar valores
NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1

# Para Vercel production:
# NEXT_PUBLIC_STATS_API_URL=https://api.ejemplo.com/api/v1
```

**Uso:**
```bash
# Copiar template
cp .env.example .env.local

# Editar con tus valores
nano .env.local
```

### `.env.production` (Automático - Vercel)

Next.js automáticamente carga variables según `NODE_ENV`.

```
NODE_ENV=production → Usa variables de Vercel dashboard
NODE_ENV=development → Usa .env.local
```

---

## Validación de Variables

### Verificar que está configurada correctamente

```bash
# En tu terminal (después de pnpm dev)
echo $NEXT_PUBLIC_STATS_API_URL

# En navegador DevTools Console
console.log(process.env.NEXT_PUBLIC_STATS_API_URL)
```

### Probando la conexión

```bash
# Test 1: Ping directo a la API
curl -I http://127.0.0.1:8000/api/v1/stats/admissions/by-year

# Test 2: A través del proxy Next.js
curl http://localhost:3000/api/stats/admissions/by-year

# Test 3: En navegador
# Abrir: http://localhost:3000/api/stats/admissions/by-year
```

---

## Cambios a Tiempo de Ejecución

### Recargar sin reiniciar servidor

```typescript
// En componente
'use client'

import { useEffect } from 'react'

export function ConfigMonitor() {
  useEffect(() => {
    const apiUrl = process.env.NEXT_PUBLIC_STATS_API_URL
    console.log('API URL:', apiUrl)
  }, [])

  return null
}
```

### Cambiar URL dinámicamente

```typescript
// NO es posible cambiar NEXT_PUBLIC_* en runtime
// Estas variables se inlinean en build time

// ALTERNATIVA: Usar API route que lee de variable
// app/api/config/api-url/route.ts
export async function GET() {
  return Response.json({
    apiUrl: process.env.NEXT_PUBLIC_STATS_API_URL
  })
}
```

---

## Variables Secretas (Futuro)

Si necesitas autenticación:

```env
# Estas NO deben ser NEXT_PUBLIC_*
# Solo disponibles en servidor

STATS_API_TOKEN=your_secret_token_here
STATS_API_KEY=your_api_key_here
```

**Uso en API route:**

```typescript
// app/api/stats/[...slug]/route.ts

export async function GET() {
  const token = process.env.STATS_API_TOKEN
  
  const response = await fetch('...', {
    headers: {
      'Authorization': `Bearer ${token}`
    }
  })
}
```

---

## Troubleshooting

### ❌ "Gráficos no cargan"

**Causa probable:** URL incorrecta o API no disponible

**Solución:**

```bash
# 1. Verificar variable está cargada
echo $NEXT_PUBLIC_STATS_API_URL

# 2. Verificar API está corriendo
curl http://127.0.0.1:8000/api/v1/stats/admissions/by-year

# 3. Verificar formato correcto
# Debe tener: http://HOST:PORT/api/v1
# NO debe tener trailing slash: /api/v1/
```

### ❌ "CORS Error"

**Causa probable:** Servidor API no permite requests desde otra URL

**Solución:** El proxy de Next.js (server-side) maneja CORS automáticamente. Si persiste:

1. Verificar CORS en servidor API
2. Agregar origen en headers CORS del API
3. Revisar configuración de firewall

### ❌ "Variables vacías"

**Causa probable:** Variable no definida en ambiente actual

**Solución:**

```bash
# En Vercel
1. Ir a Settings → Environment Variables
2. Verificar que la variable existe
3. Redeploy el proyecto

# En desarrollo local
1. Crear/editar .env.local
2. Guardar archivo
3. Reiniciar servidor: Ctrl+C y pnpm dev
```

### ❌ "Timeout de requests"

**Causa probable:** Servidor lento o timeout muy bajo

**Solución:**

```typescript
// lib/axios-client.ts
export const apiClient = axios.create({
  timeout: 30000,  // Aumentar de 30s a 60s
})
```

---

## Mejores Prácticas

### ✅ DO (Hacer)

```env
# ✅ Bien: URL completa con protocolo
NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1

# ✅ Bien: Sin trailing slash
NEXT_PUBLIC_STATS_API_URL=https://api.edu/api/v1

# ✅ Bien: Con variable de ambiente
NEXT_PUBLIC_STATS_API_URL=${API_HOST}/api/v1
```

### ❌ DON'T (No Hacer)

```env
# ❌ Mal: Variable sin NEXT_PUBLIC_
STATS_API_URL=http://localhost:8000

# ❌ Mal: URL incompleta
NEXT_PUBLIC_STATS_API_URL=/api/v1

# ❌ Mal: Sin protocolo
NEXT_PUBLIC_STATS_API_URL=127.0.0.1:8000

# ❌ Mal: Trailing slash
NEXT_PUBLIC_STATS_API_URL=http://localhost:8000/api/v1/

# ❌ Mal: Espacios
NEXT_PUBLIC_STATS_API_URL = http://localhost:8000/api/v1
```

---

## Documentación de Referencia

### Variables de Next.js

Las variables con prefijo `NEXT_PUBLIC_` son **publicamente visibles** en el cliente.

```javascript
// En componente client-side
console.log(process.env.NEXT_PUBLIC_STATS_API_URL) // ✅ Disponible

// Pero NO en secrets del server
console.log(process.env.SECRET_TOKEN) // ❌ undefined
```

### Tipos para TypeScript

```typescript
// types/env.d.ts
declare namespace NodeJS {
  interface ProcessEnv {
    NEXT_PUBLIC_STATS_API_URL: string
  }
}
```

### Verificación en Build

```bash
# Next.js valida variables en build time
pnpm build

# Si una variable requerida falta, el build falla
# Error: The environment variable X is required but not set
```

---

## Secuencia de Carga

```
1. .env.local (dev) o variables de Vercel (prod)
   ↓
2. process.env.NEXT_PUBLIC_STATS_API_URL
   ↓
3. Compilado en JavaScript del cliente
   ↓
4. Disponible en navegador como variable global
```

---

## Resumen Rápido

| Ambiente | Archivo | Variable |
|----------|---------|----------|
| **Local** | `.env.local` | `NEXT_PUBLIC_STATS_API_URL=http://127.0.0.1:8000/api/v1` |
| **Staging** | `.env.staging.local` | `NEXT_PUBLIC_STATS_API_URL=https://staging.api.edu/api/v1` |
| **Vercel Prod** | Dashboard → Env Vars | `NEXT_PUBLIC_STATS_API_URL=https://api.universidad.edu/api/v1` |

---

¿Preguntas sobre configuración? Revisar `QUICKSTART.md` o `DASHBOARD_README.md`
