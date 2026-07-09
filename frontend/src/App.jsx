import { Navigate, Route, Routes } from 'react-router-dom'
import ProtectedRoute from './components/ProtectedRoute'
import DashboardLayout from './layouts/DashboardLayout'
import { useAuth } from './context/AuthContext'
import { HOME_BY_ROLE, ROLES } from './config/roles'
import Login from './pages/Login'
import { Forbidden, NotFound } from './pages/ErrorPages'

import SuperAdminDashboard from './pages/dashboards/SuperAdminDashboard'
import InstitutionDashboard from './pages/dashboards/InstitutionDashboard'
import CampusDashboard from './pages/dashboards/CampusDashboard'
import FacultyDashboard from './pages/dashboards/FacultyDashboard'
import StudentDashboard from './pages/dashboards/StudentDashboard'

import InstitutionTypes from './pages/superadmin/InstitutionTypes'
import Institutions from './pages/superadmin/Institutions'
import Campuses from './pages/institution/Campuses'
import InstitutionAcademicYears from './pages/institution/AcademicYears'
import InstitutionDepartments from './pages/institution/Departments'
import InstitutionSemesters from './pages/institution/Semesters'
import InstitutionSections from './pages/institution/Sections'
import InstitutionSubjects from './pages/institution/Subjects'
import InstitutionFaculty from './pages/institution/Faculty'
import InstitutionStudents from './pages/institution/Students'
import InstitutionFacultyAllocations from './pages/institution/FacultyAllocations'
import InstitutionAttendanceSessions from './pages/institution/AttendanceSessions'
import AcademicYears from './pages/campus/AcademicYears'
import Departments from './pages/campus/Departments'
import Semesters from './pages/campus/Semesters'
import Sections from './pages/campus/Sections'
import Subjects from './pages/campus/Subjects'
import Faculty from './pages/campus/Faculty'
import Students from './pages/campus/Students'
import FacultyAllocations from './pages/campus/FacultyAllocations'
import CampusAttendanceSessions from './pages/campus/CampusAttendanceSessions'
import FacultySubjects from './pages/faculty/Subjects'
import FacultyAttendanceSessions from './pages/faculty/FacultyAttendanceSessions'
import MyAttendance from './pages/student/MyAttendance'
import AcademicInfo from './pages/student/AcademicInfo'

function HomeRedirect() {
  const { user } = useAuth()
  if (!user) return <Navigate to="/login" replace />
  return <Navigate to={HOME_BY_ROLE[user.role] || '/login'} replace />
}

const portal = (roles) => (
  <ProtectedRoute roles={roles}>
    <DashboardLayout />
  </ProtectedRoute>
)

export default function App() {
  return (
    <Routes>
      <Route path="/login" element={<Login />} />
      <Route path="/forbidden" element={<Forbidden />} />
      <Route path="/" element={<HomeRedirect />} />

      <Route element={portal([ROLES.SUPER_ADMIN])}>
        <Route path="/super-admin/dashboard" element={<SuperAdminDashboard />} />
        <Route path="/super-admin/institution-types" element={<InstitutionTypes />} />
        <Route path="/super-admin/institutions" element={<Institutions />} />
      </Route>

      <Route element={portal([ROLES.INSTITUTION_ADMIN])}>
        <Route path="/institution/dashboard" element={<InstitutionDashboard />} />
        <Route path="/institution/campuses" element={<Campuses />} />
        <Route path="/institution/academic-years" element={<InstitutionAcademicYears />} />
        <Route path="/institution/departments" element={<InstitutionDepartments />} />
        <Route path="/institution/semesters" element={<InstitutionSemesters />} />
        <Route path="/institution/sections" element={<InstitutionSections />} />
        <Route path="/institution/subjects" element={<InstitutionSubjects />} />
        <Route path="/institution/faculty" element={<InstitutionFaculty />} />
        <Route path="/institution/students" element={<InstitutionStudents />} />
        <Route path="/institution/faculty-allocations" element={<InstitutionFacultyAllocations />} />
        <Route path="/institution/attendance-sessions" element={<InstitutionAttendanceSessions />} />
      </Route>

      <Route element={portal([ROLES.CAMPUS_ADMIN])}>
        <Route path="/campus/dashboard" element={<CampusDashboard />} />
        <Route path="/campus/academic-years" element={<AcademicYears />} />
        <Route path="/campus/departments" element={<Departments />} />
        <Route path="/campus/semesters" element={<Semesters />} />
        <Route path="/campus/sections" element={<Sections />} />
        <Route path="/campus/subjects" element={<Subjects />} />
        <Route path="/campus/faculty" element={<Faculty />} />
        <Route path="/campus/students" element={<Students />} />
        <Route path="/campus/faculty-allocations" element={<FacultyAllocations />} />
        <Route path="/campus/attendance-sessions" element={<CampusAttendanceSessions />} />
      </Route>

      <Route element={portal([ROLES.FACULTY])}>
        <Route path="/faculty/dashboard" element={<FacultyDashboard />} />
        <Route path="/faculty/subjects" element={<FacultySubjects />} />
        <Route path="/faculty/attendance-sessions" element={<FacultyAttendanceSessions />} />
      </Route>

      <Route element={portal([ROLES.STUDENT])}>
        <Route path="/student/dashboard" element={<StudentDashboard />} />
        <Route path="/student/attendance" element={<MyAttendance />} />
        <Route path="/student/academic-info" element={<AcademicInfo />} />
      </Route>

      <Route path="*" element={<NotFound />} />
    </Routes>
  )
}
