'use client'

import { EtlStartForm } from '@/components/etl/etl-start-form'
import { EtlProgressMonitor } from '@/components/etl/etl-progress-monitor'
import { EtlHistory } from '@/components/etl/etl-history'
import { EtlDetailsModal } from '@/components/etl/etl-details-modal'
import { EtlHistoryItem, EtlRequest } from '@/lib/types/etl'
import { useFetchStats } from '@/hooks/use-fetch-stats'
import { useState } from 'react'

export default function EtlPage() {
    const [activeRequestId, setActiveRequestId] = useState<string | null>(null)
    const [historyItems, setHistoryItems] = useState<EtlHistoryItem[]>([])
    const [selectedItem, setSelectedItem] = useState<EtlHistoryItem | null>(null)
    const [showDetailsModal, setShowDetailsModal] = useState(false)

    const handleEtlStart = (requestId: string) => {
        setActiveRequestId(requestId)
    }

    const handleEtlComplete = (data: EtlRequest) => {
        // Calculate duration
        let duration = undefined
        if (data.started_at && data.finished_at) {
            const start = new Date(data.started_at).getTime()
            const finish = new Date(data.finished_at).getTime()
            duration = Math.round((finish - start) / 1000)
        }

        // Create history item
        const historyItem: EtlHistoryItem = {
            request_id: data.request_id,
            status: data.status,
            message: data.message,
            started_at: data.started_at,
            finished_at: data.finished_at,
            duration: `${duration}s` || '0s',
            result: data.result,
            option: data.option,
            end_date_time: data.end_date_time,
            error: data.error,
        }

        // Add to history
        if (data.status !== 'success') {
            localStorage.setItem('request_id', data.request_id)
            return;
        }

        // Clear active request
        setActiveRequestId(null)
    }

    const handleViewDetails = (item: EtlHistoryItem) => {
        setSelectedItem(item)
        setShowDetailsModal(true)
    }

    const handleCloseDetailsModal = () => {
        setSelectedItem(null)
        setShowDetailsModal(false)
    }

    const { data: etlHistory, isLoading: isLoadingEtlHistory } = useFetchStats<EtlHistoryItem[]>('/etl/history')
    console.log(etlHistory);

    return (
        <main className="flex w-full min-h-screen flex-col bg-background">
            {/* Header */}
            <div className="border-b">
                <div className="max-w-7xl mx-auto px-6 py-8">
                    <div className="space-y-2">
                        <h1 className="text-3xl font-bold text-foreground">ETL (Extract, Transform, Load)</h1>
                        <p className="text-muted-foreground">
                            Gestiona la carga de datos de manera incremental o completa
                        </p>
                    </div>
                </div>
            </div>

            {/* Main Content */}
            <div className="max-w-7xl mx-auto w-full px-6 py-8 flex-1">
                <div className="grid grid-cols-1 gap-8">
                    {/* Left Column */}
                    <div className="space-y-8">
                        {/* Start Form */}
                        <EtlStartForm onSuccess={handleEtlStart} />

                        {/* Active Monitor */}
                        {activeRequestId && (
                            <div className="animate-in fade-in slide-in-from-top-4 duration-300">
                                <EtlProgressMonitor
                                    requestId={activeRequestId!}
                                    onComplete={handleEtlComplete}
                                />
                            </div>
                        )}
                    </div>

                    {/* Right Column */}
                    {/* History */}
                    <EtlHistory
                        items={etlHistory!}
                        onViewDetails={handleViewDetails}
                        isLoading={isLoadingEtlHistory}
                    />
                </div>
            </div>

            {/* Details Modal */}
            <EtlDetailsModal
                item={selectedItem}
                open={showDetailsModal}
                onOpenChange={handleCloseDetailsModal}
            />
        </main>
    )
}
