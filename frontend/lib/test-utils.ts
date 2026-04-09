// Test utilities para testing de componentes

import { ReactElement } from 'react'
import { render, RenderOptions } from '@testing-library/react'

// Mock de SWR
export const createMockSWRResponse = <T,>(data: T, isLoading = false, isError = false) => ({
  data,
  isLoading,
  isError,
  error: isError ? new Error('Test error') : undefined,
  mutate: jest.fn(),
  isValidating: false,
})

// Mock de API responses
export const mockAdmissionsData = {
  data: [
    { year: 1999, total_admissions: 77 },
    { year: 2000, total_admissions: 143 },
    { year: 2001, total_admissions: 130 },
  ],
  meta: {
    as_of: '2026-04-01 18:32:25',
    freshness_seconds: -184534.89741,
    source: 'etl_replica',
  },
}

export const mockStudentData = {
  data: [
    { name: 'Facultad de Ciencias de la Salud', total: 349 },
  ],
  meta: {
    as_of: '2026-04-01 18:32:25',
    freshness_seconds: -185615.72813,
    source: 'etl_replica',
  },
}

export const mockScholarshipData = {
  data: [
    { type: 'excelencia', total: 369 },
    { type: 'deportiva', total: 323 },
    { type: 'economica', total: 306 },
  ],
  meta: {
    as_of: '2026-04-01 18:32:25',
    freshness_seconds: -186096.477368,
    source: 'etl_replica',
  },
}

// Render con providers
const AllTheProviders = ({ children }: { children: React.ReactNode }) => {
  return <>{children}</>
}

const customRender = (
  ui: ReactElement,
  options?: Omit<RenderOptions, 'wrapper'>
) => render(ui, { wrapper: AllTheProviders, ...options })

export * from '@testing-library/react'
export { customRender as render }

// Setup fetch mock
export function setupFetchMock() {
  global.fetch = jest.fn()
  return global.fetch as jest.Mock
}

// Clear fetch mock
export function clearFetchMock() {
  jest.clearAllMocks()
}

// Helper para esperar elemento
export const waitForElement = async (selector: string) => {
  let retries = 0
  while (retries < 10) {
    const element = document.querySelector(selector)
    if (element) return element
    await new Promise(resolve => setTimeout(resolve, 100))
    retries++
  }
  return null
}
