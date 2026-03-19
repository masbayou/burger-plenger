import React from 'react';

interface ButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
  color?: 'blue' | 'green' | 'red' | 'orange' | 'cyan' | 'purple';
  variant?: 'solid' | 'outline' | 'ghost';
  size?: 'sm' | 'md' | 'lg';
  children: React.ReactNode;
}

const colorStyles = {
  blue: {
    solid: 'bg-blue-500 hover:bg-blue-600 text-white border-blue-500',
    outline: 'bg-transparent hover:bg-blue-50 text-blue-500 border-blue-500',
    ghost: 'bg-transparent hover:bg-blue-50 text-blue-500 border-transparent',
  },
  green: {
    solid: 'bg-green-500 hover:bg-green-600 text-white border-green-500',
    outline: 'bg-transparent hover:bg-green-50 text-green-500 border-green-500',
    ghost: 'bg-transparent hover:bg-green-50 text-green-500 border-transparent',
  },
  red: {
    solid: 'bg-red-500 hover:bg-red-600 text-white border-red-500',
    outline: 'bg-transparent hover:bg-red-50 text-red-500 border-red-500',
    ghost: 'bg-transparent hover:bg-red-50 text-red-500 border-transparent',
  },
  orange: {
    solid: 'bg-orange-500 hover:bg-orange-600 text-white border-orange-500',
    outline: 'bg-transparent hover:bg-orange-50 text-orange-500 border-orange-500',
    ghost: 'bg-transparent hover:bg-orange-50 text-orange-500 border-transparent',
  },
  cyan: {
    solid: 'bg-cyan-500 hover:bg-cyan-600 text-white border-cyan-500',
    outline: 'bg-transparent hover:bg-cyan-50 text-cyan-500 border-cyan-500',
    ghost: 'bg-transparent hover:bg-cyan-50 text-cyan-500 border-transparent',
  },
  purple: {
    solid: 'bg-purple-500 hover:bg-purple-600 text-white border-purple-500',
    outline: 'bg-transparent hover:bg-purple-50 text-purple-500 border-purple-500',
    ghost: 'bg-transparent hover:bg-purple-50 text-purple-500 border-transparent',
  },
};

const sizeStyles = {
  sm: 'px-3 py-1.5 text-sm font-semibold rounded-lg',
  md: 'px-4 py-2 text-base font-bold rounded-xl',
  lg: 'px-6 py-3 text-lg font-bold rounded-2xl',
};

const Button = ({
  color = 'blue',
  variant = 'solid',
  size = 'md',
  children,
  className = '',
  type = 'button',
  disabled = false,
  ...props
}: ButtonProps) => {
  const baseStyles = 'inline-flex items-center justify-center gap-2 font-semibold transition-all duration-300 border disabled:opacity-50 disabled:cursor-not-allowed';

  const colorStyle = colorStyles[color][variant];
  const sizeStyle = sizeStyles[size];

  return (
    <button
      type={type}
      disabled={disabled}
      className={`${baseStyles} ${colorStyle} ${sizeStyle} ${className}`}
      {...props}
    >
      {children}
    </button>
  );
};

export default Button;
