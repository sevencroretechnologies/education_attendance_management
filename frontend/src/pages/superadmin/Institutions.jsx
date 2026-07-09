import client, { parseError } from '../../api/client'
import CrudPage from '../../components/CrudPage'
import useOptions from '../../hooks/useOptions'
import { useToast } from '../../context/ToastContext'

const statusBadge = (row) => (
  <span className={row.status ? 'badge badge--ok' : 'badge badge--off'}>
    {row.status ? 'Active' : 'Inactive'}
  </span>
)

export default function Institutions() {
  const types = useOptions('/super-admin/institution-types')
  const toast = useToast()

  const resetPassword = async (row) => {
    if (!window.confirm(`Reset the admin password for ${row.name}?`)) return
    try {
      const { data } = await client.post(`/super-admin/institutions/${row.id}/reset-password`)
      window.prompt('New temporary password (copy it now):', data.data.temporary_password)
      toast.success('Password reset successfully.')
    } catch (err) {
      toast.error(parseError(err).message)
    }
  }

  return (
    <CrudPage
      title="Institution"
      endpoint="/super-admin/institutions"
      columns={[
        { key: 'name', label: 'Name' },
        { key: 'code', label: 'Code' },
        { key: 'email', label: 'Email' },
        { key: 'campuses_count', label: 'Campuses' },
        { key: 'status', label: 'Status', render: statusBadge },
        {
          key: 'reset',
          label: '',
          render: (row) => (
            <button className="btn btn--sm" onClick={() => resetPassword(row)}>
              Reset Password
            </button>
          ),
        },
      ]}
      fields={[
        { name: 'institution_type_id', label: 'Type', type: 'select', options: types, required: true },
        { name: 'name', label: 'Name', required: true },
        { name: 'code', label: 'Code', required: true },
        { name: 'email', label: 'Email', type: 'email', required: true },
        { name: 'phone', label: 'Phone' },
        { name: 'address', label: 'Address' },
        { name: 'admin.name', label: 'Admin Name', required: true, showOnEdit: false },
        { name: 'admin.email', label: 'Admin Email', type: 'email', required: true, showOnEdit: false },
        { name: 'admin.password', label: 'Admin Password', type: 'password', required: true, showOnEdit: false },
      ]}
    />
  )
}
