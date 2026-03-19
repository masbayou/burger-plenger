import React from 'react';
import { Button } from './index';

/**
 * Button Component Examples
 *
 * This file demonstrates various ways to use the Button component
 */

export const ButtonBasicExample = () => {
  return (
    <div className="button-examples">
      {/* Basic usage with color="cyan" as requested */}
      <Button color="cyan">Save changes</Button>

      {/* Different colors */}
      <Button color="blue">Blue Button</Button>
      <Button color="green">Green Button</Button>
      <Button color="red">Delete</Button>
      <Button color="orange">Warning</Button>
      <Button color="purple">Premium</Button>

      {/* Different variants */}
      <Button color="cyan" variant="solid">Solid</Button>
      <Button color="cyan" variant="outline">Outline</Button>
      <Button color="cyan" variant="ghost">Ghost</Button>

      {/* Different sizes */}
      <Button color="cyan" size="sm">Small</Button>
      <Button color="cyan" size="md">Medium</Button>
      <Button color="cyan" size="lg">Large</Button>

      {/* Compact example - as requested */}
      <Button color="cyan" size="sm">Simpan</Button>
      <Button color="cyan" size="sm">Hapus</Button>
      <Button color="cyan" size="sm">Edit</Button>

      {/* With icons */}
      <Button color="cyan">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" width="18" height="18">
          <line x1="12" y1="5" x2="12" y2="19"></line>
          <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Add New
      </Button>

      {/* Disabled state */}
      <Button color="cyan" disabled>Disabled</Button>

      {/* Loading state */}
      <Button color="cyan" disabled>Loading...</Button>
    </div>
  );
};

/**
 * Usage in User Creation Form
 * Replacing the original HTML button with React Button component
 */
export const UserFormExample = () => {
  const [isSubmitting, setIsSubmitting] = React.useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);
    // Simulate API call
    await new Promise(resolve => setTimeout(resolve, 2000));
    setIsSubmitting(false);
  };

  return (
    <form onSubmit={handleSubmit}>
      {/* Form fields here... */}

      <div className="form-actions">
        <Button
          type="button"
          variant="outline"
          color="blue"
          onClick={() => window.history.back()}
        >
          Cancel
        </Button>

        {/* This replaces the original HTML button: */}
        {/* <button type="submit" class="form-submit">Buat Pengguna</button> */}
        <Button
          type="submit"
          color="cyan"
          disabled={isSubmitting}
        >
          {isSubmitting ? 'Creating...' : 'Buat Pengguna'}
        </Button>
      </div>
    </form>
  );
};

/**
 * Complete example matching the user's request
 */
export const ExactExample = () => {
  return (
    <Button color="cyan" size="md">
      Simpan
    </Button>
  );
};

export default ButtonBasicExample;
