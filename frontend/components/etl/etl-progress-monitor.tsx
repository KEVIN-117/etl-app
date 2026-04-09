'use client'

import { useEffect, useState } from 'react'
import { useEtlStatus } from '@/hooks/use-etl-status'
import { EtlRequest, ETLStatus } from '@/lib/types/etl'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Progress } from '@/components/ui/progress'
import { Badge } from '@/components/ui/badge'
import { CheckCircle2, AlertCircle, Clock, Loader } from 'lucide-react'

interface EtlProgressMonitorProps {
    requestId: string
    onComplete?: (data: EtlRequest) => void
}

export function EtlProgressMonitor({ requestId, onComplete }: EtlProgressMonitorProps) {
    const { data, isCompleted, progress, error } = useEtlStatus({
        requestId: '63b056f4-8977-4fcd-a920-67982e9bb637',
        pollInterval: 2000,
        onComplete,
    })

    const [displayStatus, setDisplayStatus] = useState<ETLStatus>('queued')

    useEffect(() => {
        if (data?.status) {
            setDisplayStatus(data.status)
        }
    }, [data?.status])

    const getStatusColor = (status: ETLStatus) => {
        switch (status) {
            case 'success':
                return 'bg-green-500 text-white'
            case 'failed':
            case 'error':
                return 'bg-red-500 text-white'
            case 'processing':
                return 'bg-blue-500 text-white'
            case 'queued':
                return 'bg-yellow-500 text-white'
            default:
                return 'bg-gray-500 text-white'
        }
    }

    const getStatusLabel = (status: ETLStatus) => {
        switch (status) {
            case 'queued':
                return 'Encolado'
            case 'processing':
                return 'Procesando'
            case 'success':
                return 'Completado'
            case 'failed':
            case 'error':
                return 'Error'
            default:
                return 'Desconocido'
        }
    }

    const getStatusIcon = (status: ETLStatus) => {
        switch (status) {
            case 'processing':
                return <Loader className="w-4 h-4 animate-spin" />
            case 'success':
                return <CheckCircle2 className="w-4 h-4" />
            case 'failed':
            case 'error':
                return <AlertCircle className="w-4 h-4" />
            case 'queued':
                return <Clock className="w-4 h-4" />
            default:
                return null
        }
    }

    return (
        <Card>
            <CardHeader>
                <div className="flex items-center justify-between">
                    <div>
                        <CardTitle>Monitor de Proceso ETL</CardTitle>
                        <CardDescription>ID: {requestId}</CardDescription>
                    </div>
                    <Badge className={getStatusColor(displayStatus)}>
                        <span className="flex items-center gap-2">
                            {getStatusIcon(displayStatus)}
                            {getStatusLabel(displayStatus)}
                        </span>
                    </Badge>
                </div>
            </CardHeader>
            <CardContent className="space-y-4">
                <div>
                    <div className="flex items-center justify-between mb-2">
                        <span className="text-sm font-medium">Progreso General</span>
                        <span className="text-sm text-muted-foreground">{Math.round(progress)}%</span>
                    </div>
                    <Progress value={progress} className="h-3" />
                </div>

                {data?.message && (
                    <div className="p-3 bg-muted rounded-md">
                        <p className="text-sm text-muted-foreground">{data.message}</p>
                    </div>
                )}

                {error && (
                    <div className="p-3 bg-red-50 dark:bg-red-950 rounded-md border border-red-200 dark:border-red-800">
                        <p className="text-sm text-red-700 dark:text-red-200">{error.message}</p>
                    </div>
                )}

                {data?.result?.datasets && (
                    <div className="space-y-2">
                        <h4 className="text-sm font-semibold">Datasets</h4>
                        <div className="grid gap-2">
                            {Object.entries(data.result.datasets).map(([name, dataset]) => (
                                <div key={name} className="flex items-center justify-between p-2 bg-muted rounded-md">
                                    <span className="text-sm capitalize font-medium">{name}</span>
                                    <Badge
                                        variant={dataset.status === 'success' ? 'default' : 'destructive'}
                                        className="text-xs"
                                    >
                                        {dataset.status === 'success' ? 'Completado' : 'Error'}
                                    </Badge>
                                </div>
                            ))}
                        </div>
                    </div>
                )}

                {data?.started_at && (
                    <div className="text-xs text-muted-foreground space-y-1 pt-2 border-t">
                        <p>Iniciado: {new Date(data.started_at).toLocaleString('es-ES')}</p>
                        {data.finished_at && (
                            <p>Finalizado: {new Date(data.finished_at).toLocaleString('es-ES')}</p>
                        )}
                        {data.started_at && data.finished_at && (
                            <p>
                                Duración: {Math.round((new Date(data.finished_at).getTime() - new Date(data.started_at).getTime()) / 1000)}s
                            </p>
                        )}
                    </div>
                )}
            </CardContent>
        </Card>
    )
}
