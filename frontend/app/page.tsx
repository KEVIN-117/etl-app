'use client'

import { Header } from '@/components/dashboard/header'
import { KeyMetrics } from '@/components/dashboard/key-metrics'
import { AdmissionsByYearChart } from '@/components/dashboard/charts/admissions-by-year'
import { ScoreDistributionChart } from '@/components/dashboard/charts/score-distribution'
import { StudentsByFacultyChart } from '@/components/dashboard/charts/students-by-faculty'
import { AgeDistributionChart } from '@/components/dashboard/charts/age-distribution'
import { ScholarshipsDistributionChart } from '@/components/dashboard/charts/scholarships-distribution'
import { GraduatesByModalityChart } from '@/components/dashboard/charts/graduates-modality'
import { RegistrationsByYearChart } from '@/components/dashboard/charts/registrations-by-year'
import { EnrollmentTypesChart } from '@/components/dashboard/charts/enrollment-types'
import { AverageScoresChart } from '@/components/dashboard/charts/average-scores'
import { DashboardSidebar } from "@/components/core/sidebar";
import { SidebarProvider } from '@/components/ui/sidebar'
import { DashboardContent } from '@/components/core/content'



export default function DashboardPage() {
  return (
    <main className="flex min-h-screen w-full flex-col bg-background">
      <DashboardContent />
      <div className="flex-1 space-y-8 p-8">
        <div>
          <h1 className="text-3xl font-bold text-foreground">Dashboard de Estadísticas</h1>
          <p className="text-muted-foreground mt-2">Portal de datos y análisis institucionales</p>
        </div>

        {/* Key Metrics Section */}
        <section>
          <h2 className="text-xl font-semibold mb-4">Métricas Clave</h2>
          <KeyMetrics />
        </section>

        {/* Admissions Section */}
        <section>
          <h2 className="text-xl font-semibold mb-4">Admisiones</h2>
          <div className="grid gap-6 md:grid-cols-1">
            <AdmissionsByYearChart />
            <AverageScoresChart />
            <ScoreDistributionChart />
            <StudentsByFacultyChart />
          </div>
        </section>

        {/* Students Section */}
        <section>
          <h2 className="text-xl font-semibold mb-4">Estudiantes</h2>
          <div className="grid gap-6 md:grid-cols-1">
            <AgeDistributionChart />
            <ScholarshipsDistributionChart />
          </div>
        </section>

        {/* Registrations & Graduates Section */}
        <section>
          <h2 className="text-xl font-semibold mb-4">Registros y Egresados</h2>
          <div className="grid gap-6 md:grid-cols-2">
            <RegistrationsByYearChart />
            <EnrollmentTypesChart />
            <GraduatesByModalityChart />
          </div>
        </section>

        {/* Footer Info */}
        <div className="text-center text-sm text-muted-foreground py-8 border-t">
          <p>Datos actualizados al 2026-04-01</p>
          <p>Sistema de Estadísticas Universitarias</p>
        </div>
      </div>
    </main>
  )
}
