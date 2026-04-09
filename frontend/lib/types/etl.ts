export type ETLStatus = 'queued' | 'processing' | 'success' | 'failed' | 'error'

export interface EtlDatasetResult {
    status: 'success' | 'error'
    run_id: number
    message: string
    error: string | null
}

export interface EtlProcessResult {
    status: 'success' | 'failed' | 'error'
    message: string
    mode: string
    datasets: {
        [key: string]: EtlDatasetResult
    }
    error: string | null
}

export interface EtlRequest {
    request_id: string
    status: ETLStatus
    message: string
    result: EtlProcessResult | null
    error: string | null
    started_at: string | null
    finished_at: string | null
    option: string
    end_date_time: string | null
}

export interface EtlInitResponse {
    request_id: string
    status: ETLStatus
    message: string
    status_url: string
    broadcast: {
        channel: string
        event: string
    }
}
/*
{
    "request_id": "acc715fc-32ae-4d73-9adf-0d775545bb05",
    "option": "incremental",
    "end_date_time": null,
    "status": "success",
    "message": "ETL finished successfully.",
    "result": {
        "status": "success",
        "message": "ETL finished successfully.",
        "mode": "incremental",
        "datasets": {
            "faculties": {
                "status": "success",
                "run_id": 1,
                "message": "Successfully running ETL job for dataset: faculties",
                "error": null
            },
            "programs": {
                "status": "success",
                "run_id": 2,
                "message": "Successfully running ETL job for dataset: programs",
                "error": null
            },
            "students": {
                "status": "success",
                "run_id": 3,
                "message": "Successfully running ETL job for dataset: students",
                "error": null
            },
            "admissions": {
                "status": "success",
                "run_id": 4,
                "message": "Successfully running ETL job for dataset: admissions",
                "error": null
            },
            "enrollment": {
                "status": "success",
                "run_id": 5,
                "message": "Successfully running ETL job for dataset: enrollment",
                "error": null
            },
            "graduate": {
                "status": "success",
                "run_id": 6,
                "message": "Successfully running ETL job for dataset: graduate",
                "error": null
            },
            "teachers": {
                "status": "success",
                "run_id": 7,
                "message": "Successfully running ETL job for dataset: teachers",
                "error": null
            },
            "scholarships": {
                "status": "success",
                "run_id": 8,
                "message": "Successfully running ETL job for dataset: scholarships",
                "error": null
            }
        },
        "error": null
    },
    "error": null,
    "started_at": "2026-04-01 18:23:25",
    "finished_at": "2026-04-01 18:32:25",
    "duration": "00:09:00"
}
*/

interface EtlProcessItemResult {
    status: ETLStatus
    message: string
    mode: string
    datasets: {
        [key: string]: {
            status: ETLStatus
            run_id: number
            message: string
            error: string | null
        }
    }
    error: string | null
}
export interface EtlHistoryItem {
    request_id: string
    option: string
    end_date_time: string | null
    status: ETLStatus
    message: string
    result: EtlProcessItemResult | null
    error: string | null
    started_at: string | null
    finished_at: string | null
    duration?: string
}

export interface EtlStartPayload {
    endDateTime?: string
    option?: 'full' | 'incremental' | 'range_date'
}
