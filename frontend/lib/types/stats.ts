export interface StatsMeta {
  as_of: string
  freshness_seconds: number
  source: string
}

export interface AdmissionsByYear {
  year: number
  total_admissions: number
}

export interface AdmissionsByFaculty {
  faculty_name: string
  total_admissions: number
}

export interface AdmissionsByCareer {
  career_name: string
  total_admissions: number
}

export interface AverageScore {
  year: number
  average_score: string
}

export interface ScoreDistribution {
  score_range: string
  total: number
}

export interface StudentsByFaculty {
  name: string
  total: number
}

export interface StudentsByGender {
  gender: string
  total: number
}

export interface StudentsByCareer {
  name: string
  total: number
}

export interface YearOnYearGrowth {
  year: number
  total: number
}

export interface AgeDistribution {
  age: string
  total: number
}

export interface GraduatesByModality {
  modality_name: string
  total_graduates: number
}

export interface RegistrationsByYear {
  year: number
  total_registrations: number
}

export interface RegistrationsByFaculty {
  faculty_name: string
  total_registrations: number
}

export interface RegistrationsByCareer {
  career_name: string
  total_registrations: number
}

export interface RegistrationsByEnrollmentType {
  name: string
  total: number
}

export interface ScholarshipAmount {
  total: number
}

export interface ScholarshipTypeDistribution {
  type: string
  total: number
}

export interface StatsResponse<T> {
  data: T
  meta: StatsMeta
}
