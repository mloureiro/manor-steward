/**
 * Spacing Design Tokens
 * Define consistent spacing scale for margins, padding, gaps, etc.
 * Based on 4px base unit
 */

export const spacing = {
  0: "0",
  1: "0.25rem", // 4px
  2: "0.5rem", // 8px
  3: "0.75rem", // 12px
  4: "1rem", // 16px
  5: "1.25rem", // 20px
  6: "1.5rem", // 24px
  8: "2rem", // 32px
  10: "2.5rem", // 40px
  12: "3rem", // 48px
  16: "4rem", // 64px
  20: "5rem", // 80px
} as const;

// Common spacing patterns
export const spacingPatterns = {
  containerPadding: {
    mobile: spacing[4], // 16px
    tablet: spacing[6], // 24px
    desktop: spacing[8], // 32px
  },
  sectionGap: {
    small: spacing[8], // 32px
    medium: spacing[12], // 48px
    large: spacing[16], // 64px
  },
  componentGap: {
    tight: spacing[2], // 8px
    normal: spacing[4], // 16px
    relaxed: spacing[6], // 24px
  },
} as const;
