/**
 * Luxury Theme - Color Design Tokens
 * Warm, sophisticated palette for user-facing experience
 */

export const colors = {
  // Primary brand colors - warm blacks and neutrals
  primary: {
    50: "#fafaf9",
    100: "#f5f5f4",
    200: "#e7e5e4",
    300: "#d6d3d1",
    400: "#a8a29e",
    500: "#78716c",
    600: "#57534e",
    700: "#44403c",
    800: "#292524",
    900: "#1c1917",
  },

  // Warm neutral backgrounds (beiges/creams)
  neutral: {
    50: "#fafaf9",
    100: "#f5f1ed", // Light warm cream
    200: "#ede8e3", // Medium warm cream
    300: "#e3ddd6",
    400: "#c9c3bb",
    500: "#a8a29e",
    600: "#78716c",
    700: "#57534e",
    800: "#44403c",
    900: "#292524",
  },

  // Accent color - coral/red for interactions
  accent: {
    50: "#fef2f2",
    100: "#fee2e2",
    200: "#fecaca",
    300: "#fca5a5",
    400: "#f87171",
    500: "#ef4444", // Primary accent
    600: "#dc2626",
    700: "#b91c1c",
    800: "#991b1b",
    900: "#7f1d1d",
  },

  // Semantic colors (subtle versions)
  success: {
    50: "#f0fdf4",
    100: "#dcfce7",
    500: "#22c55e",
    700: "#15803d",
  },

  error: {
    50: "#fef2f2",
    100: "#fee2e2",
    500: "#ef4444",
    700: "#b91c1c",
  },

  warning: {
    50: "#fffbeb",
    100: "#fef3c7",
    500: "#f59e0b",
    700: "#b45309",
  },

  info: {
    50: "#eff6ff",
    100: "#dbeafe",
    500: "#3b82f6",
    700: "#1d4ed8",
  },

  // Base colors
  white: "#ffffff",
  black: "#1c1917",
} as const;

// Semantic color mappings for luxury theme
export const semanticColors = {
  background: {
    primary: colors.white,
    secondary: colors.neutral[100], // Light warm cream
    tertiary: colors.neutral[200], // Medium warm cream
  },
  foreground: {
    primary: colors.black, // Deep warm black
    secondary: colors.primary[700],
    tertiary: colors.primary[500],
  },
  border: {
    default: colors.neutral[300],
    hover: colors.neutral[400],
    focus: colors.accent[500],
  },
  interactive: {
    default: colors.black,
    hover: colors.accent[500],
    active: colors.accent[600],
  },
} as const;
