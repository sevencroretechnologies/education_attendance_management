import CampusScope from '../../components/CampusScope'
import CrudPage from '../../components/CrudPage'
import statusBadge from '../../components/statusBadge'

export default function InstitutionDepartments() {
  return (
    <CampusScope>
      {(campusId) => (
        <CrudPage
          title="Department"
          endpoint="/institution/departments"
          scope={{ campus_id: campusId }}
          columns={[
            { key: 'name', label: 'Name' },
            { key: 'code', label: 'Code' },
            { key: 'status', label: 'Status', render: statusBadge },
          ]}
          fields={[
            { name: 'name', label: 'Name', required: true },
            { name: 'code', label: 'Code', required: true },
          ]}
        />
      )}
    </CampusScope>
  )
}
