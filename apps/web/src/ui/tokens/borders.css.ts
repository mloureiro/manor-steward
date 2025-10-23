/**
 * Border Design Tokens
 * Define border widths and radii
 */

export const borderWidth = {
  none: "0",
  thin: "1px",
  medium: "2px",
  thick: "4px",
} as const;

export const borderRadius = {
  none: "0",
  sm: "0.125rem", // 2px
  base: "0.25rem", // 4px
  md: "0.375rem", // 6px
  lg: "0.5rem", // 8px
  xl: "0.75rem", // 12px
  "2xl": "1rem", // 16px
  "3xl": "1.5rem", // 24px
  full: "9999px",
} as const;
