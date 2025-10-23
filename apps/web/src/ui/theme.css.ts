/**
 * Theme Contract
 * Defines the structure that all themes must implement
 */

import { createThemeContract, createTheme } from "@vanilla-extract/css";
import * as luxuryTokens from "./tokens/themes/luxury";
import * as adminTokens from "./tokens/themes/admin";

// Define the contract - the shape that all themes must follow
export const themeContract = createThemeContract({
  color: {
    background: {
      primary: null,
      secondary: null,
      tertiary: null,
      overlay: null,
      elevated: null,
    },
    foreground: {
      default: null,
      muted: null,
      subtle: null,
      disabled: null,
    },
    border: {
      default: null,
      muted: null,
      strong: null,
      focus: null,
    },
    surface: {
      raised: null,
      sunken: null,
    },
    interactive: {
      default: null,
      hover: null,
      pressed: null,
      disabled: null,
    },
    accent: {
      default: null,
      subtle: null,
      strong: null,
    },
    semantic: {
      success: null,
      successSubtle: null,
      successStrong: null,
      error: null,
      errorSubtle: null,
      errorStrong: null,
      warning: null,
      warningSubtle: null,
      warningStrong: null,
      info: null,
      infoSubtle: null,
      infoStrong: null,
    },
  },
  typography: {
    fontFamily: {
      primary: null, // Main font for body/UI
      heading: null, // Font for headings
      mono: null,
    },
  },
});

// Luxury theme implementation
export const luxuryTheme = createTheme(themeContract, {
  color: {
    background: {
      primary: luxuryTokens.colors.background.primary,
      secondary: luxuryTokens.colors.background.secondary,
      tertiary: luxuryTokens.colors.background.tertiary,
      overlay: luxuryTokens.colors.background.overlay,
      elevated: luxuryTokens.colors.background.elevated,
    },
    foreground: {
      default: luxuryTokens.colors.foreground.default,
      muted: luxuryTokens.colors.foreground.muted,
      subtle: luxuryTokens.colors.foreground.subtle,
      disabled: luxuryTokens.colors.foreground.disabled,
    },
    border: {
      default: luxuryTokens.colors.border.default,
      muted: luxuryTokens.colors.border.muted,
      strong: luxuryTokens.colors.border.strong,
      focus: luxuryTokens.colors.border.focus,
    },
    surface: {
      raised: luxuryTokens.colors.surface.raised,
      sunken: luxuryTokens.colors.surface.sunken,
    },
    interactive: {
      default: luxuryTokens.colors.interactive.default,
      hover: luxuryTokens.colors.interactive.hover,
      pressed: luxuryTokens.colors.interactive.pressed,
      disabled: luxuryTokens.colors.interactive.disabled,
    },
    accent: {
      default: luxuryTokens.colors.accent.default,
      subtle: luxuryTokens.colors.accent.subtle,
      strong: luxuryTokens.colors.accent.strong,
    },
    semantic: {
      success: luxuryTokens.colors.semantic.success,
      successSubtle: luxuryTokens.colors.semantic.successSubtle,
      successStrong: luxuryTokens.colors.semantic.successStrong,
      error: luxuryTokens.colors.semantic.error,
      errorSubtle: luxuryTokens.colors.semantic.errorSubtle,
      errorStrong: luxuryTokens.colors.semantic.errorStrong,
      warning: luxuryTokens.colors.semantic.warning,
      warningSubtle: luxuryTokens.colors.semantic.warningSubtle,
      warningStrong: luxuryTokens.colors.semantic.warningStrong,
      info: luxuryTokens.colors.semantic.info,
      infoSubtle: luxuryTokens.colors.semantic.infoSubtle,
      infoStrong: luxuryTokens.colors.semantic.infoStrong,
    },
  },
  typography: {
    fontFamily: {
      primary: luxuryTokens.fontFamily.sans,
      heading: luxuryTokens.fontFamily.serif,
      mono: luxuryTokens.fontFamily.mono,
    },
  },
});

// Admin theme implementation
export const adminTheme = createTheme(themeContract, {
  color: {
    background: {
      primary: adminTokens.colors.background.primary,
      secondary: adminTokens.colors.background.secondary,
      tertiary: adminTokens.colors.background.tertiary,
      overlay: adminTokens.colors.background.overlay,
      elevated: adminTokens.colors.background.elevated,
    },
    foreground: {
      default: adminTokens.colors.foreground.default,
      muted: adminTokens.colors.foreground.muted,
      subtle: adminTokens.colors.foreground.subtle,
      disabled: adminTokens.colors.foreground.disabled,
    },
    border: {
      default: adminTokens.colors.border.default,
      muted: adminTokens.colors.border.muted,
      strong: adminTokens.colors.border.strong,
      focus: adminTokens.colors.border.focus,
    },
    surface: {
      raised: adminTokens.colors.surface.raised,
      sunken: adminTokens.colors.surface.sunken,
    },
    interactive: {
      default: adminTokens.colors.interactive.default,
      hover: adminTokens.colors.interactive.hover,
      pressed: adminTokens.colors.interactive.pressed,
      disabled: adminTokens.colors.interactive.disabled,
    },
    accent: {
      default: adminTokens.colors.accent.default,
      subtle: adminTokens.colors.accent.subtle,
      strong: adminTokens.colors.accent.strong,
    },
    semantic: {
      success: adminTokens.colors.semantic.success,
      successSubtle: adminTokens.colors.semantic.successSubtle,
      successStrong: adminTokens.colors.semantic.successStrong,
      error: adminTokens.colors.semantic.error,
      errorSubtle: adminTokens.colors.semantic.errorSubtle,
      errorStrong: adminTokens.colors.semantic.errorStrong,
      warning: adminTokens.colors.semantic.warning,
      warningSubtle: adminTokens.colors.semantic.warningSubtle,
      warningStrong: adminTokens.colors.semantic.warningStrong,
      info: adminTokens.colors.semantic.info,
      infoSubtle: adminTokens.colors.semantic.infoSubtle,
      infoStrong: adminTokens.colors.semantic.infoStrong,
    },
  },
  typography: {
    fontFamily: {
      primary: adminTokens.fontFamily.sans,
      heading: adminTokens.fontFamily.sans,
      mono: adminTokens.fontFamily.mono,
    },
  },
});
