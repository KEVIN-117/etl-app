import { Skeleton } from '@/components/ui/skeleton'
import { Card } from '@/components/ui/card'

export function ChartSkeleton() {
  return (
    <Card className="p-6">
      <Skeleton className="h-6 w-32 mb-4" />
      <Skeleton className="h-64 w-full" />
    </Card>
  )
}

export function StatCardSkeleton() {
  return (
    <Card className="p-6">
      <Skeleton className="h-4 w-24 mb-2" />
      <Skeleton className="h-10 w-20" />
    </Card>
  )
}
