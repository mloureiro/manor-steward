/**
 * Admin Theme - Color Design Tokens
 * Cool, functional palette for backoffice/admin panel
 * Semantic-first approach: primitives → semantics
 */

// 1. PRIMITIVE COLORS (raw values - internal use only)
const primitives = {
  // Cool grays
  gray: {
    lightest: "#fafafa",
    lighter: "#f5f5f5",
    light: "#e5e5e5",
    base: "#d4d4d4",
    dark: "#a3a3a3",
    darker: "#737373",
    darkest: "#525252",
  },

  // Primary blue
  blue: {
    subtle: "#e0f2fe",
    light: "#7dd3fc",
    base: "#0ea5e9",
    dark: "#0284c7",
    strong: "#0369a1",
  },

  // Semantic primitives
  successGreen: {
    subtle: "#dcfce7",
    base: "#22c55e",
    strong: "#15803d",
  },

  errorRed: {
    subtle: "#fee2e2",
    base: "#ef4444",
    strong: "#b91c1c",
  },

  warningAmber: {
    subtle: "#fef3c7",
    base: "#f59e0b",
    strong: "#b45309",
  },

  infoBlue: {
    subtle: "#dbeafe",
    base: "#3b82f6",
    strong: "#1d4ed8",
  },

  // Pure
  white: "#ffffff",
  black: "#171717",
} as const;

// 2. SEMANTIC COLORS (what you actually use in components)
export const colors = {
  // Backgrounds
  background: {
    primary: primitives.white,
    secondary: primitives.gray.lightest,
    tertiary: primitives.gray.lighter,
    overlay: "rgba(23, 23, 23, 0.8)", // Semi-transparent black
    elevated: primitives.white, // For cards/modals
  },

  // Foreground (text, icons)
  foreground: {
    default: primitives.black, // Primary text
    muted: "#404040", // Secondary text
    subtle: primitives.gray.darker, // Tertiary text, placeholders
    disabled: primitives.gray.dark, // Disabled state
  },

  // Borders
  border: {
    default: primitives.gray.light,
    muted: primitives.gray.lighter,
    strong: primitives.gray.base,
    focus: primitives.blue.base,
  },

  // Surfaces (cards, panels)
  surface: {
    raised: primitives.white, // Elevated above background
    sunken: primitives.gray.lightest, // Recessed below background
  },

  // Interactive elements (buttons, links, etc.)
  interactive: {
    default: primitives.blue.base,
    hover: primitives.blue.dark,
    pressed: primitives.blue.strong,
    disabled: primitives.gray.dark,
  },

  // Accent color (same as interactive for admin)
  accent: {
    default: primitives.blue.base,
    subtle: primitives.blue.subtle,
    strong: primitives.blue.strong,
  },

  // Semantic states
  semantic: {
    success: primitives.successGreen.base,
    successSubtle: primitives.successGreen.subtle,
    successStrong: primitives.successGreen.strong,

    error: primitives.errorRed.base,
    errorSubtle: primitives.errorRed.subtle,
    errorStrong: primitives.errorRed.strong,

    warning: primitives.warningAmber.base,
    warningSubtle: primitives.warningAmber.subtle,
    warningStrong: primitives.warningAmber.strong,

    info: primitives.infoBlue.base,
    infoSubtle: primitives.infoBlue.subtle,
    infoStrong: primitives.infoBlue.strong,
  },
} as const;
