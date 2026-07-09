import CrudPage from '../../components/CrudPage'

const statusBadge = (row) => (
  <span className={row.status ? 'badge badge--ok' : 'badge badge--off'}>
    {row.status ? 'Active' : 'Inactive'}
  </span>
)

export default function Campuses() {
  return (
    <CrudPage
      title="Campus"
      endpoint="/institution/campuses"
      columns={[
        { key: 'name', label: 'Name' },
        { key: 'code', label: 'Code' },
        { key: 'email', label: 'Email' },
        { key: 'faculties_count', label: 'Faculty' },
        { key: 'students_count', label: 'Students' },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'name', label: 'Name', required: true },
        { name: 'code', label: 'Code', required: true },
        { name: 'email', label: 'Email', type: 'email' },
        { name: 'phone', label: 'Phone' },
        { name: 'address', label: 'Address' },
        { name: 'admin.name', label: 'Admin Name', required: true, showOnEdit: false },
        { name: 'admin.email', label: 'Admin Email', type: 'email', required: true, showOnEdit: false },
        { name: 'admin.password', label: 'Admin Password', type: 'password', required: true, showOnEdit: false },
      ]}
    />
  )
}
