export const ROLES = {
  SUPER_ADMIN: 'super_admin',
  INSTITUTION_ADMIN: 'institution_admin',
  CAMPUS_ADMIN: 'campus_admin',
  FACULTY: 'faculty',
  STUDENT: 'student',
}

// The landing route for each role after login.
export const HOME_BY_ROLE = {
  super_admin: '/super-admin/dashboard',
  institution_admin: '/institution/dashboard',
  campus_admin: '/campus/dashboard',
  faculty: '/faculty/dashboard',
  student: '/student/dashboard',
}

// Role-based sidebar navigation. `api` is the resource base used by CRUD pages.
export const NAV_BY_ROLE = {
  super_admin: [
    { label: 'Dashboard', to: '/super-admin/dashboard' },
    { label: 'Institution Types', to: '/super-admin/institution-types' },
    { label: 'Institutions', to: '/super-admin/institutions' },
  ],
  institution_admin: [
    { label: 'Dashboard', to: '/institution/dashboard' },
    { label: 'Campuses', to: '/institution/campuses' },
    { label: 'Academic Years', to: '/institution/academic-years' },
    { label: 'Departments', to: '/institution/departments' },
    { label: 'Semesters', to: '/institution/semesters' },
    { label: 'Sections', to: '/institution/sections' },
    { label: 'Subjects', to: '/institution/subjects' },
    { label: 'Faculty', to: '/institution/faculty' },
    { label: 'Students', to: '/institution/students' },
    { label: 'Faculty Allocations', to: '/institution/faculty-allocations' },
    { label: 'Attendance Sessions', to: '/institution/attendance-sessions' },
  ],
  campus_admin: [
    { label: 'Dashboard', to: '/campus/dashboard' },
    { label: 'Academic Years', to: '/campus/academic-years' },
    { label: 'Departments', to: '/campus/departments' },
    { label: 'Semesters', to: '/campus/semesters' },
    { label: 'Sections', to: '/campus/sections' },
    { label: 'Subjects', to: '/campus/subjects' },
    { label: 'Faculty', to: '/campus/faculty' },
    { label: 'Students', to: '/campus/students' },
    { label: 'Faculty Allocations', to: '/campus/faculty-allocations' },
    { label: 'Attendance Sessions', to: '/campus/attendance-sessions' },
  ],
  faculty: [
    { label: 'Dashboard', to: '/faculty/dashboard' },
    { label: 'My Subjects', to: '/faculty/subjects' },
    { label: 'Attendance Sessions', to: '/faculty/attendance-sessions' },
  ],
  student: [
    { label: 'Dashboard', to: '/student/dashboard' },
    { label: 'My Attendance', to: '/student/attendance' },
    { label: 'Academic Info', to: '/student/academic-info' },
  ],
}
