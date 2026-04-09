'use client'

import { EtlHistoryItem } from '@/lib/types/etl'
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { ScrollArea } from '@/components/ui/scroll-area'
import { Copy, Check } from 'lucide-react'
import { useState } from 'react'

interface EtlDetailsModalProps {
    item: EtlHistoryItem | null
    open: boolean
    onOpenChange: (open: boolean) => void
}

export function EtlDetailsModal({ item, open, onOpenChange }: EtlDetailsModalProps) {
    const [copiedId, setCopiedId] = useState(false)

    if (!item) return null

    const handleCopyId = () => {
        navigator.clipboard.writeText(item.request_id)
        setCopiedId(true)
        setTimeout(() => setCopiedId(false), 2000)
    }

    const getStatusColor = (status: string) => {
        switch (status) {
            case 'success':
                return 'bg-green-500/10 text-green-700 dark:text-green-400'
            case 'failed':
            case 'error':
                return 'bg-red-500/10 text-red-700 dark:text-red-400'
            case 'processing':
                return 'bg-blue-500/10 text-blue-700 dark:text-blue-400'
            case 'queued':
                return 'bg-yellow-500/10 text-yellow-700 dark:text-yellow-400'
            default:
                return 'bg-gray-500/10 text-gray-700 dark:text-gray-400'
        }
    }

    const formatDate = (dateString: string | null) => {
        if (!dateString) return '-'
        return new Date(dateString).toLocaleString('es-ES', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        })
    }

    return (
        <Dialog open={open} onOpenChange={onOpenChange}>
            <DialogContent className="max-w-4xl max-h-[80vh]">
                <DialogHeader>
                    <DialogTitle>Detalles de la Ejecución ETL</DialogTitle>
                    <DialogDescription>Información completa del proceso</DialogDescription>
                </DialogHeader>

                <ScrollArea className="h-auto max-h-[calc(80vh-120px)] pr-4">
                    <div className="space-y-6">
                        {/* Request ID */}
                        <div className="space-y-2">
                            <h3 className="font-semibold text-sm">ID de Solicitud</h3>
                            <div className="flex items-center gap-2 p-3 bg-muted rounded-md">
                                <code className="text-xs font-mono flex-1 break-all">{item.request_id}</code>
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    onClick={handleCopyId}
                                    className="shrink-0"
                                >
                                    {copiedId ? (
                                        <Check className="w-4 h-4 text-green-600" />
                                    ) : (
                                        <Copy className="w-4 h-4" />
                                    )}
                                </Button>
                            </div>
                        </div>

                        {/* Status */}
                        <div className="space-y-2">
                            <h3 className="font-semibold text-sm">Estado</h3>
                            <Badge className={`${getStatusColor(item.status)} capitalize`}>
                                {item.status}
                            </Badge>
                        </div>

                        {/* Message */}
                        {item.message && (
                            <div className="space-y-2">
                                <h3 className="font-semibold text-sm">Mensaje</h3>
                                <p className="text-sm text-muted-foreground p-3 bg-muted rounded-md">
                                    {item.message}
                                </p>
                            </div>
                        )}

                        {/* Timeline */}
                        <div className="space-y-2">
                            <h3 className="font-semibold text-sm">Línea de Tiempo</h3>
                            <div className="space-y-3">
                                {item.started_at && (
                                    <div className="flex items-start gap-3">
                                        <div className="w-2 h-2 rounded-full bg-blue-500 mt-1.5 shrink-0" />
                                        <div>
                                            <p className="text-xs font-medium">Iniciado</p>
                                            <p className="text-xs text-muted-foreground">
                                                {formatDate(item.started_at)}
                                            </p>
                                        </div>
                                    </div>
                                )}

                                {item.finished_at && (
                                    <div className="flex items-start gap-3">
                                        <div className={`w-2 h-2 rounded-full ${item.status === 'success' ? 'bg-green-500' : 'bg-red-500'} mt-1.5 shrink-0`} />
                                        <div>
                                            <p className="text-xs font-medium">Finalizado</p>
                                            <p className="text-xs text-muted-foreground">
                                                {formatDate(item.finished_at)}
                                            </p>
                                        </div>
                                    </div>
                                )}

                                {item.duration && (
                                    <div className="flex items-start gap-3">
                                        <div className="w-2 h-2 rounded-full bg-purple-500 mt-1.5 shrink-0" />
                                        <div>
                                            <p className="text-xs font-medium">Duración</p>
                                            <p className="text-xs text-muted-foreground">{item.duration}s</p>
                                        </div>
                                    </div>
                                )}
                            </div>
                        </div>

                        {/* Datasets Results */}
                        {item.result?.datasets && (
                            <div className="space-y-2">
                                <h3 className="font-semibold text-sm">Resultados por Dataset</h3>
                                <div className="space-y-2">
                                    {Object.entries(item.result.datasets).map(([name, dataset]) => (
                                        <div
                                            key={name}
                                            className="p-3 border rounded-md space-y-1 hover:bg-muted/50 transition"
                                        >
                                            <div className="flex items-center justify-between">
                                                <span className="font-mono text-sm capitalize">{name}</span>
                                                <Badge
                                                    variant={dataset.status === 'success' ? 'default' : 'destructive'}
                                                    className="text-xs"
                                                >
                                                    {dataset.status}
                                                </Badge>
                                            </div>
                                            <p className="text-xs text-muted-foreground">{dataset.message}</p>
                                            {dataset.run_id && (
                                                <p className="text-xs text-muted-foreground">Run ID: {dataset.run_id}</p>
                                            )}
                                            {dataset.error && (
                                                <p className="text-xs text-red-600 dark:text-red-400">{dataset.error}</p>
                                            )}
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}

                        {/* Result Summary */}
                        {item.result && (
                            <div className="space-y-2">
                                <h3 className="font-semibold text-sm">Resumen</h3>
                                <div className="p-3 bg-muted rounded-md space-y-1">
                                    <div className="flex justify-between items-center text-sm">
                                        <span className="text-muted-foreground">Modo:</span>
                                        <span className="capitalize font-medium">{item.result.mode}</span>
                                    </div>
                                    <div className="flex justify-between items-center text-sm">
                                        <span className="text-muted-foreground">Estado General:</span>
                                        <span className="capitalize font-medium">{item.result.status}</span>
                                    </div>
                                </div>
                            </div>
                        )}
                    </div>
                </ScrollArea>
            </DialogContent>
        </Dialog>
    )
}
