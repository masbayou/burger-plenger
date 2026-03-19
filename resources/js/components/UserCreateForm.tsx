import React, { useState } from 'react';
import Button from './Button';

interface UserCreateFormProps {
  onSubmit?: (data: UserData) => void;
  onCancel?: () => void;
}

interface UserData {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
  role: 'superadmin' | 'admin' | 'employee';
}

const UserCreateForm: React.FC<UserCreateFormProps> = ({
  onSubmit,
  onCancel,
}) => {
  const [formData, setFormData] = useState<UserData>({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'employee',
  });

  const [errors, setErrors] = useState<Record<string, string>>({});
  const [isSubmitting, setIsSubmitting] = useState(false);

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLSelectElement>) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value,
    }));
    // Clear error when user starts typing
    if (errors[name]) {
      setErrors(prev => {
        const newErrors = { ...prev };
        delete newErrors[name];
        return newErrors;
      });
    }
  };

  const validateForm = (): boolean => {
    const newErrors: Record<string, string> = {};

    if (!formData.name.trim()) {
      newErrors.name = 'Nama wajib diisi';
    }

    if (!formData.email.trim()) {
      newErrors.email = 'Email wajib diisi';
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.email)) {
      newErrors.email = 'Format email tidak valid';
    }

    if (!formData.password) {
      newErrors.password = 'Password wajib diisi';
    } else if (formData.password.length < 8) {
      newErrors.password = 'Password minimal 8 karakter';
    }

    if (formData.password !== formData.password_confirmation) {
      newErrors.password_confirmation = 'Konfirmasi password tidak cocok';
    }

    if (!formData.role) {
      newErrors.role = 'Role wajib dipilih';
    }

    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();

    if (!validateForm()) {
      return;
    }

    setIsSubmitting(true);

    try {
      if (onSubmit) {
        await onSubmit(formData);
      } else {
        // Default form submission (for traditional form handling)
        const response = await fetch('/admin/users', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
          },
          body: JSON.stringify(formData),
        });

        if (response.ok) {
          window.location.href = '/admin/users';
        } else {
          const data = await response.json();
          setErrors(data.errors || {});
        }
      }
    } catch (error) {
      console.error('Error creating user:', error);
      setErrors({ general: 'Terjadi kesalahan saat membuat user' });
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <div className="create-user-container">
      {/* Form Card */}
      <div className="form-card">
        <div className="form-header">
          <h2>Informasi Pengguna</h2>
          <p>Lengkapi formulir di bawah ini untuk membuat pengguna baru</p>
        </div>

        {errors.general && (
          <div className="error-message">
            <strong>Terjadi kesalahan:</strong>
            <p>{errors.general}</p>
          </div>
        )}

        <form onSubmit={handleSubmit}>
          {/* Name */}
          <div className="form-group">
            <label className="form-label" htmlFor="name">
              Nama Lengkap
            </label>
            <input
              type="text"
              id="name"
              name="name"
              className={`form-input ${errors.name ? 'error' : ''}`}
              placeholder="Contoh: John Doe"
              value={formData.name}
              onChange={handleChange}
              required
              autoFocus
            />
            {errors.name && (
              <div className="form-help" style={{ color: '#ef4444' }}>
                {errors.name}
              </div>
            )}
          </div>

          {/* Email */}
          <div className="form-group">
            <label className="form-label" htmlFor="email">
              Alamat Email
            </label>
            <input
              type="email"
              id="email"
              name="email"
              className={`form-input ${errors.email ? 'error' : ''}`}
              placeholder="contoh@email.com"
              value={formData.email}
              onChange={handleChange}
              required
            />
            {errors.email && (
              <div className="form-help" style={{ color: '#ef4444' }}>
                {errors.email}
              </div>
            )}
          </div>

          {/* Password */}
          <div className="form-group">
            <label className="form-label" htmlFor="password">
              Password
            </label>
            <input
              type="password"
              id="password"
              name="password"
              className={`form-input ${errors.password ? 'error' : ''}`}
              placeholder="Minimal 8 karakter"
              value={formData.password}
              onChange={handleChange}
              required
            />
            <div className="form-help">Minimal 8 karakter</div>
            {errors.password && (
              <div className="form-help" style={{ color: '#ef4444' }}>
                {errors.password}
              </div>
            )}
          </div>

          {/* Confirm Password */}
          <div className="form-group">
            <label className="form-label" htmlFor="password_confirmation">
              Konfirmasi Password
            </label>
            <input
              type="password"
              id="password_confirmation"
              name="password_confirmation"
              className={`form-input ${errors.password_confirmation ? 'error' : ''}`}
              placeholder="Ulangi password"
              value={formData.password_confirmation}
              onChange={handleChange}
              required
            />
            {errors.password_confirmation && (
              <div className="form-help" style={{ color: '#ef4444' }}>
                {errors.password_confirmation}
              </div>
            )}
          </div>

          {/* Role */}
          <div className="form-group">
            <label className="form-label" htmlFor="role">
              Role Pengguna
            </label>
            <select
              id="role"
              name="role"
              className={`form-select ${errors.role ? 'error' : ''}`}
              value={formData.role}
              onChange={handleChange}
              required
            >
              <option value="">Pilih Role</option>
              <option value="superadmin">
                Superadmin - Akses penuh ke semua fitur
              </option>
              <option value="admin">
                Admin - Akses manajemen pesanan dan produk
              </option>
              <option value="employee">
                Employee - Akses terbatas untuk operasional
              </option>
            </select>
            <div className="form-help">Pilih role sesuai dengan tanggung jawab pengguna</div>
            {errors.role && (
              <div className="form-help" style={{ color: '#ef4444' }}>
                {errors.role}
              </div>
            )}
          </div>

          {/* Actions */}
          <div className="form-actions">
            {onCancel ? (
              <Button
                type="button"
                variant="outline"
                color="blue"
                onClick={onCancel}
              >
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" width="18" height="18">
                  <line x1="19" y1="12" x2="5" y2="12"></line>
                  <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Batal
              </Button>
            ) : (
              <a href="/admin/users" className="form-cancel">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" width="18" height="18">
                  <line x1="19" y1="12" x2="5" y2="12"></line>
                  <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Batal
              </a>
            )}

            <Button
              type="submit"
              color="cyan"
              size="md"
              disabled={isSubmitting}
            >
              {isSubmitting ? 'Menyimpan...' : 'Simpan'}
            </Button>
          </div>
        </form>
      </div>
    </div>
  );
};

export default UserCreateForm;
