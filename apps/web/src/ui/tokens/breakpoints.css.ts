/**
 * Breakpoint Design Tokens
 * Define responsive breakpoints for media queries
 * Mobile-first approach
 */

export const breakpoints = {
  mobile: 640,
  tablet: 768,
  desktop: 1024,
  wide: 1280,
  ultrawide: 1536,
} as const;

// Pixel values as strings for direct use in media queries
export const breakpointsPx = {
  mobile: `${breakpoints.mobile}px`,
  tablet: `${breakpoints.tablet}px`,
  desktop: `${breakpoints.desktop}px`,
  wide: `${breakpoints.wide}px`,
  ultrawide: `${breakpoints.ultrawide}px`,
} as const;

// Media query helpers
export const mediaQueries = {
  mobile: `screen and (min-width: ${breakpointsPx.mobile})`,
  tablet: `screen and (min-width: ${breakpointsPx.tablet})`,
  desktop: `screen and (min-width: ${breakpointsPx.desktop})`,
  wide: `screen and (min-width: ${breakpointsPx.wide})`,
  ultrawide: `screen and (min-width: ${breakpointsPx.ultrawide})`,
} as const;

// Max-width media queries (for mobile-first adjustments)
export const mediaQueriesMax = {
  mobile: `screen and (max-width: ${breakpoints.tablet - 1}px)`,
  tablet: `screen and (max-width: ${breakpoints.desktop - 1}px)`,
  desktop: `screen and (max-width: ${breakpoints.wide - 1}px)`,
  wide: `screen and (max-width: ${breakpoints.ultrawide - 1}px)`,
} as const;
