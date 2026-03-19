// Export all components for easy importing
export { default as Button } from './Button';
export { default as UserCreateForm } from './UserCreateForm';

// Example usage:
import { Button } from '@/components/button';

function Example() {
  return <Button color="cyan">Save changes</Button>;
}
