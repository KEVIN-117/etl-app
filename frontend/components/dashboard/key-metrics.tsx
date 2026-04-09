'use client'

import { useFetchStats } from '@/hooks/use-fetch-stats'
import { StatsResponse } from '@/lib/types/stats'
import { StatCard } from '@/components/core/stats-cards'
import { School01Icon } from '@hugeicons/core-free-icons'

export function KeyMetrics() {
  const { data: scholarships, isLoading: isLoadingScholarships } = useFetchStats<StatsResponse<{ total: number }[]>>(
    '/stats/scholarships/amount'
  )

  const { data: scholarshipPercent, isLoading: isLoadingPercent } = useFetchStats<StatsResponse<number>>(
    '/stats/scholarships/percentage'
  )

  /*
{
  "data": [
    {
      "year": 2013,
      "total_registrations": 1359
    }
  ],
}
  */
  const { data: registrations, isLoading: isLoadingReg } = useFetchStats<StatsResponse<{ year: number, total_registrations: number }[]>>(
    '/stats/registrations/by-year',
    { year: '2013' }
  )

  const totalScholarships = scholarships?.data?.[0]?.total || 0
  const scholarshipPercentage = scholarshipPercent?.data || 0
  const totalRegistrations = registrations?.data?.[0]?.total_registrations || 0

  return (
    <div className="grid gap-4 md:grid-cols-3">
      <StatCard
        stat={{
          title: 'Total de Becas',
          value: totalScholarships.toString(),
          description: 'Total de becas otorgadas',
          isLoading: isLoadingScholarships,
          icon: School01Icon,
        }}
      />
      <StatCard
        stat={{
          title: 'Porcentaje de Cobertura',
          value: scholarshipPercentage.toString(),
          description: 'Porcentaje de estudiantes con becas',
          isLoading: isLoadingPercent,
          icon: School01Icon,
        }}
      />
      <StatCard
        stat={{
          title: 'Registros (2013)',
          value: totalRegistrations.toString(),
          description: 'Total de registros en el año 2013',
          isLoading: isLoadingReg,
          icon: School01Icon,
        }}
      />
    </div>
  )
}
