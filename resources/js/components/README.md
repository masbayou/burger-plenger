# React Components - User Management

## 📁 Component Structure

```
resources/js/components/
├── Button.tsx              # Reusable Button component
├── UserCreateForm.tsx      # User creation form with React Button
├── ButtonExamples.tsx      # Usage examples
└── index.ts               # Export file for easy imports
```

## 🚀 Quick Start

### Installation

Make sure you have the required dependencies:

```bash
npm install react react-dom typescript
npm install -D @types/react @types/react-dom
npm install tailwindcss  # For styling
```

### Basic Usage

```tsx
import { Button } from '@/components/button';

function Example() {
  return <Button color="cyan">Save changes</Button>;
}
```

## 🔘 Button Component

### Props

```typescript
interface ButtonProps {
  color?: 'blue' | 'green' | 'red' | 'orange' | 'cyan' | 'purple';
  variant?: 'solid' | 'outline' | 'ghost';
  size?: 'sm' | 'md' | 'lg';
  children: React.ReactNode;
  type?: 'button' | 'submit' | 'reset';
  disabled?: boolean;
  className?: string;
  onClick?: () => void;
}
```

### Examples

#### 1. Basic Button (As Requested)

```tsx
import { Button } from '@/components/button';

function UserForm() {
  return (
    <form>
      {/* Form fields */}
      <Button type="submit" color="cyan" size="md">
        Simpan
      </Button>
    </form>
  );
}
```

#### 2. Different Colors

```tsx
<Button color="blue">Blue</Button>
<Button color="cyan">Cyan</Button>
<Button color="green">Green</Button>
<Button color="red">Delete</Button>
<Button color="orange">Warning</Button>
<Button color="purple">Premium</Button>
```

#### 3. Different Variants

```tsx
<Button color="cyan" variant="solid">Solid</Button>
<Button color="cyan" variant="outline">Outline</Button>
<Button color="cyan" variant="ghost">Ghost</Button>
```

#### 4. Different Sizes

```tsx
<Button color="cyan" size="sm">Small</Button>
<Button color="cyan" size="md">Medium</Button>
<Button color="cyan" size="lg">Large</Button>
```

#### 5. With Icons

```tsx
<Button color="cyan">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" width="18" height="18">
    <line x1="12" y1="5" x2="12" y2="19"></line>
    <line x1="5" y1="12" x2="19" y2="12"></line>
  </svg>
  Add New
</Button>
```

#### 6. Loading State

```tsx
function CreateUserForm() {
  const [isSubmitting, setIsSubmitting] = useState(false);

  return (
    <Button color="cyan" disabled={isSubmitting}>
      {isSubmitting ? 'Creating...' : 'Buat Pengguna'}
    </Button>
  );
}
```

## 👤 UserCreateForm Component

Complete form for creating users with React Button component:

```tsx
import { UserCreateForm } from '@/components';

function CreateUserPage() {
  const handleUserCreate = async (userData) => {
    // Handle user creation
    console.log('Creating user:', userData);
  };

  return (
    <UserCreateForm
      onSubmit={handleUserCreate}
      onCancel={() => window.history.back()}
    />
  );
}
```

## 🔗 Integration with Laravel

### Option 1: Using Inertia.js

```tsx
// resources/js/Pages/Users/Create.tsx
import React from 'react';
import { UserCreateForm } from '@/components';
import { useForm } from '@inertiajs/react';

export default function CreateUser() {
  const { data, setData, post, processing, errors } = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'employee',
  });

  const handleSubmit = (e) => {
    e.preventDefault();
    post('/admin/users');
  };

  return (
    <UserCreateForm
      onSubmit={handleSubmit}
      errors={errors}
      processing={processing}
    />
  );
}
```

### Option 2: Using Laravel + React (Traditional)

```tsx
// resources/js/components/UserCreateFormWrapper.tsx
import React from 'react';
import { UserCreateForm } from './index';

function UserCreateFormWrapper() {
  const handleSubmit = async (userData: UserData) => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const response = await fetch('/admin/users', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken || '',
      },
      body: JSON.stringify(userData),
    });

    if (response.ok) {
      window.location.href = '/admin/users';
    }
  };

  return <UserCreateForm onSubmit={handleSubmit} />;
}

// Mount to DOM
const root = document.getElementById('user-create-form-root');
if (root) {
  ReactDOM.createRoot(root).render(<UserCreateFormWrapper />);
}
```

### Option 3: Update Blade Template (Hybrid)

```blade
{{-- resources/views/admin/users/create.blade.php ---

<div id="user-create-form-root"></div>

@vite('resources/js/components/UserCreateFormWrapper.tsx')

<script>
  // Data passed from Blade to React
  window.__INITIAL_STATE__ = @json($errors);
</script>
```

## 📦 File Structure

```
burger-plenger/
├── resources/
│   ├── js/
│   │   └── components/
│   │       ├── Button.tsx                 # Button component
│   │       ├── UserCreateForm.tsx         # User creation form
│   │       ├── ButtonExamples.tsx         # Usage examples
│   │       └── index.ts                   # Exports
│   └── views/
│       └── admin/
│           └── users/
│               ├── index.blade.php        # User list (Blade)
│               ├── create.blade.php       # Create form (Blade)
│               └── edit.blade.php         # Edit form (Blade)
```

## 🎨 Migration from Blade to React

### Before (Blade):

```blade
<button type="submit" class="form-submit">
  Buat Pengguna
</button>
```

### After (React):

```tsx
import { Button } from '@/components/button';

<Button type="submit" color="cyan">
  Buat Pengguna
</Button>
```

## 🔧 Build & Deploy

```bash
# Build for production
npm run build

# Watch for changes during development
npm run dev
```

## 📝 Notes

- Button component uses Tailwind CSS classes
- Colors match the existing design system
- Fully responsive and accessible
- TypeScript support included
- Easy to integrate with existing Laravel backend

## 🎯 Next Steps

1. Install required dependencies
2. Choose integration method (Inertia.js, Traditional, or Hybrid)
3. Update Blade templates to use React components
4. Test form submission and validation
5. Deploy and verify functionality
