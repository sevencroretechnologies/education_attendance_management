import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'
import { useToast } from '../context/ToastContext'
import { parseError } from '../api/client'
import { HOME_BY_ROLE } from '../config/roles'

const DEMO_ACCOUNTS = [
  { label: 'Super Admin', email: 'superadmin@erp.test' },
  { label: 'Institution Admin', email: 'institution@erp.test' },
  { label: 'Campus Admin', email: 'campus@erp.test' },
  { label: 'Faculty', email: 'faculty@erp.test' },
  { label: 'Student', email: 'student1@erp.test' },
]

export default function Login() {
  const { login } = useAuth()
  const toast = useToast()
  const navigate = useNavigate()
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [submitting, setSubmitting] = useState(false)

  const submit = async (e) => {
    e.preventDefault()
    setSubmitting(true)
    try {
      const user = await login(email, password)
      toast.success('Logged in successfully.')
      navigate(HOME_BY_ROLE[user.role] || '/', { replace: true })
    } catch (err) {
      toast.error(parseError(err).message)
    } finally {
      setSubmitting(false)
    }
  }

  return (
    <div className="auth-page">
      <div className="auth-card">
        <h1 className="auth-card__title">ERP Attendance</h1>
        <p className="auth-card__subtitle">Sign in to your portal</p>
        <form onSubmit={submit} className="form">
          <div className="form-group">
            <label>Email</label>
            <input
              className="input"
              type="email"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              required
              autoFocus
            />
          </div>
          <div className="form-group">
            <label>Password</label>
            <input
              className="input"
              type="password"
              value={password}
              onChange={(e) => setPassword(e.target.value)}
              required
            />
          </div>
          <button className="btn btn--primary btn--block" disabled={submitting}>
            {submitting ? 'Signing in...' : 'Sign In'}
          </button>
        </form>
        <div className="demo-accounts">
          <span className="demo-accounts__title">Demo accounts (password: Password123!)</span>
          {DEMO_ACCOUNTS.map((a) => (
            <button
              key={a.email}
              className="demo-accounts__item"
              onClick={() => {
                setEmail(a.email)
                setPassword('Password123!')
              }}
            >
              {a.label}
            </button>
          ))}
        </div>
      </div>
    </div>
  )
}
