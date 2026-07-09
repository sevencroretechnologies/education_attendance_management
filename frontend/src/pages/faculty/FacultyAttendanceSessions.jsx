import AttendanceSessions from '../AttendanceSessions'

export default function FacultyAttendanceSessions() {
  return <AttendanceSessions base="/faculty" allocationsEndpoint="/faculty/subjects" />
}
