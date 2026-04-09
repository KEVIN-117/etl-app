'use client'

import { useEffect, useState } from 'react'
import { EtlHistoryItem, ETLStatus } from '@/lib/types/etl'
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table'
import { Badge } from '@/components/ui/badge'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { CheckCircle2, AlertCircle, Clock, Loader, Eye } from 'lucide-react'

interface EtlHistoryProps {
    items: EtlHistoryItem[]
    onViewDetails: (item: EtlHistoryItem) => void
    isLoading?: boolean
}

export function EtlHistory({ items, onViewDetails, isLoading }: EtlHistoryProps) {
    const getStatusColor = (status: ETLStatus) => {
        switch (status) {
            case 'success':
                return 'bg-green-500/10 text-green-700 dark:text-green-400 border-green-200 dark:border-green-800'
            case 'failed':
            case 'error':
                return 'bg-red-500/10 text-red-700 dark:text-red-400 border-red-200 dark:border-red-800'
            case 'processing':
                return 'bg-blue-500/10 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-800'
            case 'queued':
                return 'bg-yellow-500/10 text-yellow-700 dark:text-yellow-400 border-yellow-200 dark:border-yellow-800'
            default:
                return 'bg-gray-500/10 text-gray-700 dark:text-gray-400'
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

    const formatDate = (dateString: string | null) => {
        if (!dateString) return '-'
        return new Date(dateString).toLocaleString('es-BO', {
            year: 'numeric',
            month: '2-digit',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        })
    }

    const getDuration = (startedAt: string | null, finishedAt: string | null) => {
        if (!startedAt || !finishedAt) return '-'
        const start = new Date(startedAt).getTime()
        const finish = new Date(finishedAt).getTime()
        const seconds = Math.round((finish - start) / 1000)
        const hours = Math.floor(seconds / 3600)
        const minutes = Math.floor((seconds % 3600) / 60)
        const secs = seconds % 60
        return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`
    }

    return (
        <Card>
            <CardHeader>
                <CardTitle>Historial de Ejecuciones</CardTitle>
                <CardDescription>Últimos procesos ETL ejecutados</CardDescription>
            </CardHeader>
            <CardContent>
                {(!items || items.length === 0) ? (
                    <div className="flex items-center justify-center py-12 text-center">
                        <div className="space-y-2">
                            <Clock className="w-12 h-12 text-muted-foreground mx-auto opacity-50" />
                            <p className="text-sm text-muted-foreground">
                                {isLoading ? 'Cargando historial...' : 'No hay ejecuciones registradas'}
                            </p>
                        </div>
                    </div>
                ) : (
                    <div className="overflow-x-auto">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>ID de Solicitud</TableHead>
                                    <TableHead>Estado</TableHead>
                                    <TableHead>Iniciado</TableHead>
                                    <TableHead>Finalizado</TableHead>
                                    <TableHead>Duración</TableHead>
                                    <TableHead className="text-right">Acciones</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                {items?.map((item) => (
                                    <TableRow key={item.request_id} className="hover:bg-muted/50">
                                        <TableCell className="font-mono text-xs">{item.request_id.substring(0, 8)}...</TableCell>
                                        <TableCell>
                                            <Badge
                                                variant="outline"
                                                className={getStatusColor(item.status)}
                                            >
                                                <span className="flex items-center gap-2">
                                                    {getStatusIcon(item.status)}
                                                    {getStatusLabel(item.status)}
                                                </span>
                                            </Badge>
                                        </TableCell>
                                        <TableCell className="text-sm">{formatDate(item.started_at)}</TableCell>
                                        <TableCell className="text-sm">{formatDate(item.finished_at)}</TableCell>
                                        <TableCell className="text-sm">
                                            {getDuration(item.started_at, item.finished_at)}
                                        </TableCell>
                                        <TableCell className="text-right">
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                onClick={() => onViewDetails(item)}
                                            >
                                                <Eye className="w-4 h-4" />
                                            </Button>
                                        </TableCell>
                                    </TableRow>
                                ))}
                            </TableBody>
                        </Table>
                    </div>
                )}
            </CardContent>
        </Card>
    )
}
