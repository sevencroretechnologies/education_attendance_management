import { NavLink, Outlet, useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'
import { NAV_BY_ROLE } from '../config/roles'

const ROLE_LABELS = {
  super_admin: 'Super Admin',
  institution_admin: 'Institution Admin',
  campus_admin: 'Campus Admin',
  faculty: 'Faculty',
  student: 'Student',
}

export default function DashboardLayout() {
  const { user, logout } = useAuth()
  const navigate = useNavigate()
  const items = NAV_BY_ROLE[user.role] || []

  const handleLogout = async () => {
    await logout()
    navigate('/login', { replace: true })
  }

  return (
    <div className="layout">
      <aside className="sidebar">
        <div className="sidebar__brand">ERP Attendance</div>
        <div className="sidebar__role">{ROLE_LABELS[user.role]}</div>
        <nav className="sidebar__nav">
          {items.map((item) => (
            <NavLink
              key={item.to}
              to={item.to}
              className={({ isActive }) => (isActive ? 'nav-link nav-link--active' : 'nav-link')}
            >
              {item.label}
            </NavLink>
          ))}
        </nav>
      </aside>
      <div className="main">
        <header className="topbar">
          <div />
          <div className="topbar__user">
            <span>{user.name}</span>
            <button className="btn btn--ghost" onClick={handleLogout}>
              Logout
            </button>
          </div>
        </header>
        <main className="content">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
