import AttendanceSessions from '../AttendanceSessions'
import CampusScope from '../../components/CampusScope'

export default function InstitutionAttendanceSessions() {
  return (
    <CampusScope>
      {(campusId) => (
        <AttendanceSessions
          base="/institution"
          allocationsEndpoint="/institution/faculty-allocations"
          scope={{ campus_id: campusId }}
        />
      )}
    </CampusScope>
  )
}
