import CrudPage from '../../components/CrudPage'

const statusBadge = (row) => (
  <span className={row.status ? 'badge badge--ok' : 'badge badge--off'}>
    {row.status ? 'Active' : 'Inactive'}
  </span>
)

export default function InstitutionTypes() {
  return (
    <CrudPage
      title="Institution Type"
      endpoint="/super-admin/institution-types"
      columns={[
        { key: 'name', label: 'Name' },
        { key: 'slug', label: 'Slug' },
        { key: 'institutions_count', label: 'Institutions' },
        { key: 'status', label: 'Status', render: statusBadge },
      ]}
      fields={[
        { name: 'name', label: 'Name', required: true },
        { name: 'description', label: 'Description' },
      ]}
    />
  )
}
