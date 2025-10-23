/**
 * Luxury Theme - Color Design Tokens
 * Warm, sophisticated palette for user-facing experience
 * Semantic-first approach: primitives → semantics
 */

// 1. PRIMITIVE COLORS (raw values - internal use only)
const primitives = {
  // Warm neutrals (creams/beiges)
  cream: {
    lightest: "#fafaf9",
    lighter: "#f5f1ed",
    light: "#ede8e3",
    base: "#e3ddd6",
    dark: "#c9c3bb",
  },

  // Warm blacks/grays
  stone: {
    light: "#a8a29e",
    base: "#78716c",
    dark: "#57534e",
    darker: "#44403c",
    darkest: "#292524",
  },

  // Accent - coral/red
  coral: {
    subtle: "#fee2e2",
    light: "#fca5a5",
    base: "#ef4444",
    dark: "#dc2626",
    strong: "#b91c1c",
  },

  // Semantic primitives
  successGreen: {
    subtle: "#dcfce7",
    base: "#22c55e",
    strong: "#15803d",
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
  black: "#1c1917",
} as const;

// 2. SEMANTIC COLORS (what you actually use in components)
export const colors = {
  // Backgrounds
  background: {
    primary: primitives.white,
    secondary: primitives.cream.lighter, // Light warm cream
    tertiary: primitives.cream.light, // Medium warm cream
    overlay: "rgba(28, 25, 23, 0.8)", // Semi-transparent black
    elevated: primitives.white, // For cards/modals
  },

  // Foreground (text, icons)
  foreground: {
    default: primitives.black, // Primary text
    muted: primitives.stone.darker, // Secondary text
    subtle: primitives.stone.base, // Tertiary text, placeholders
    disabled: primitives.stone.light, // Disabled state
  },

  // Borders
  border: {
    default: primitives.cream.base,
    muted: primitives.cream.light,
    strong: primitives.cream.dark,
    focus: primitives.coral.base,
  },

  // Surfaces (cards, panels)
  surface: {
    raised: primitives.white, // Elevated above background
    sunken: primitives.cream.lightest, // Recessed below background
  },

  // Interactive elements (buttons, links, etc.)
  interactive: {
    default: primitives.black,
    hover: primitives.coral.base,
    pressed: primitives.coral.dark,
    disabled: primitives.stone.light,
  },

  // Accent color
  accent: {
    default: primitives.coral.base,
    subtle: primitives.coral.subtle,
    strong: primitives.coral.strong,
  },

  // Semantic states
  semantic: {
    success: primitives.successGreen.base,
    successSubtle: primitives.successGreen.subtle,
    successStrong: primitives.successGreen.strong,

    error: primitives.coral.base,
    errorSubtle: primitives.coral.subtle,
    errorStrong: primitives.coral.strong,

    warning: primitives.warningAmber.base,
    warningSubtle: primitives.warningAmber.subtle,
    warningStrong: primitives.warningAmber.strong,

    info: primitives.infoBlue.base,
    infoSubtle: primitives.infoBlue.subtle,
    infoStrong: primitives.infoBlue.strong,
  },
} as const;
