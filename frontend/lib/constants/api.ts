// API Endpoints Configuration
export const STATS_ENDPOINTS = {
  // Admissions
  ADMISSIONS_BY_YEAR: '/stats/admissions/by-year',
  ADMISSIONS_BY_FACULTY: '/stats/admissions/by-faculty',
  ADMISSIONS_BY_CAREER: '/stats/admissions/by-career',
  ADMISSIONS_SCORE_AVERAGE: '/stats/admissions/score-average',
  ADMISSIONS_SCORE_DISTRIBUTION: '/stats/admissions/score-distribution',

  // Students
  STUDENTS_BY_GESTION: '/stats/students/by-gestion',
  STUDENTS_BY_FACULTY: '/stats/students/by-faculty',
  STUDENTS_BY_GENDER: '/stats/students/by-gender',
  STUDENTS_BY_CAREER: '/stats/students/by-career',
  STUDENTS_YEAR_ON_YEAR: '/stats/students/year-on-year-growth',
  STUDENTS_AGE_DISTRIBUTION: '/stats/students/age-distribution',

  // Graduates
  GRADUATES: '/stats/graduates',
  GRADUATES_BY_YEAR: '/stats/graduates/by-year',
  GRADUATES_BY_MODALITY: '/stats/graduates/modality-title',

  // Registrations
  REGISTRATIONS: '/stats/registrations',
  REGISTRATIONS_BY_YEAR: '/stats/registrations/by-year',
  REGISTRATIONS_BY_FACULTY: '/stats/registrations/by-faculty',
  REGISTRATIONS_BY_CAREER: '/stats/registrations/by-career',
  REGISTRATIONS_BY_ENROLLMENT_TYPE: '/stats/registrations/by-enrollment-type',

  // Scholarships
  SCHOLARSHIPS: '/stats/scholarships',
  SCHOLARSHIPS_AMOUNT: '/stats/scholarships/amount',
  SCHOLARSHIPS_PERCENTAGE: '/stats/scholarships/percentage',
  SCHOLARSHIPS_TYPE_DISTRIBUTION: '/stats/scholarships/type-distribution',

  // Teachers
  TEACHERS: '/stats/teachers',
}

// Cache configuration (in seconds)
export const CACHE_DURATION = {
  SHORT: 300, // 5 minutes
  MEDIUM: 3600, // 1 hour
  LONG: 86400, // 24 hours
}
