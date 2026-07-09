import AttendanceSessions from '../AttendanceSessions'

export default function CampusAttendanceSessions() {
  return <AttendanceSessions base="/campus" allocationsEndpoint="/campus/faculty-allocations" />
}
