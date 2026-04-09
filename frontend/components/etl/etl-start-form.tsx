'use client'

import { useState } from 'react'
import { useEtlStart } from '@/hooks/use-etl-start'
import { EtlStartPayload } from '@/lib/types/etl'
import { Button } from '@/components/ui/button'
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card'
import { Input } from '@/components/ui/input'
import { AlertCircle } from 'lucide-react'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select'

interface EtlStartFormProps {
    onSuccess: (requestId: string) => void
}

export function EtlStartForm({ onSuccess }: EtlStartFormProps) {
    const { startEtl, isLoading, error } = useEtlStart()
    const [endDateTime, setEndDateTime] = useState<string>('')
    const [option, setOption] = useState<'incremental' | 'full' | 'range_date'>('incremental')

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault()

        const payload: EtlStartPayload = {
            option,
            ...(endDateTime && { endDateTime }),
        }

        const requestId = await startEtl(payload)
        if (requestId) {
            onSuccess(requestId)
        }
    }

    return (
        <Card>
            <CardHeader>
                <CardTitle>Iniciar Proceso ETL</CardTitle>
                <CardDescription>Carga datos de forma incremental o completa</CardDescription>
            </CardHeader>
            <CardContent>
                <form onSubmit={handleSubmit} className="space-y-6">
                    <div className="space-y-2">
                        <label className="text-sm font-medium">Tipo de Carga</label>
                        <Select value={option} onValueChange={(val) => setOption(val as 'incremental' | 'full' | 'range_date')}>
                            <SelectTrigger>
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="incremental">Incremental (solo nuevos datos)</SelectItem>
                                <SelectItem value="full">Completa (todos los datos)</SelectItem>
                                <SelectItem value="range_date">Rango de fechas</SelectItem>
                            </SelectContent>
                        </Select>
                        <p className="text-xs text-muted-foreground">
                            {option === 'incremental'
                                ? 'Carga solo los datos nuevos desde la última ejecución'
                                : 'Carga todos los datos desde el principio'}
                        </p>
                    </div>

                    {option === 'range_date' && (
                        <div className="space-y-2">
                            <label className="text-sm font-medium">Fecha y Hora Final (Opcional)</label>
                            <Input
                                type="date"
                                value={endDateTime}
                                onChange={(e) => setEndDateTime(e.target.value)}
                                disabled={isLoading}
                            />
                            <p className="text-xs text-muted-foreground">
                                Deja en blanco para usar la fecha actual
                            </p>
                        </div>
                    )}

                    {error && (
                        <div className="p-3 bg-red-50 dark:bg-red-950 rounded-md border border-red-200 dark:border-red-800 flex gap-2">
                            <AlertCircle className="w-4 h-4 text-red-700 dark:text-red-200 mt-0.5 shrink-0" />
                            <p className="text-sm text-red-700 dark:text-red-200">{error.message}</p>
                        </div>
                    )}

                    <Button
                        type="submit"
                        disabled={isLoading}
                        className="w-full"
                        size="lg"
                    >
                        {isLoading ? 'Iniciando...' : 'Iniciar ETL'}
                    </Button>
                </form>
            </CardContent>
        </Card>
    )
}
