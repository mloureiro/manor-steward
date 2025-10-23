# UI System

The ManorSteward UI system provides a complete design foundation with dual-theme support.

## Structure

```
src/ui/
├── tokens/              # Design tokens
│   ├── spacing.css.ts
│   ├── breakpoints.css.ts
│   ├── borders.css.ts
│   ├── shadows.css.ts
│   ├── zIndex.css.ts
│   └── themes/
│       ├── luxury/      # User-facing theme
│       └── admin/       # Backoffice theme
├── theme.css.ts         # Theme contract & implementations
├── global.css.ts        # Global styles
├── ThemeProvider.tsx    # Theme context provider
└── index.ts             # Public API
```

## Themes

### Luxury Theme (User-facing)

- Warm color palette (creams, beiges, black, coral accents)
- Serif fonts for headings, elegant sans-serif for UI
- Sophisticated, understated aesthetic

### Admin Theme (Backoffice)

- Cool palette (grays, blues)
- Modern sans-serif throughout
- Functional, efficient interface

## Usage

### Using Theme Variables in Components

Components reference semantic color tokens from the theme contract, which automatically adapt to the active theme:

```typescript
import { style } from "@vanilla-extract/css";
import { themeContract } from "~/ui/theme.css";
import { spacing, borderRadius } from "~/ui/tokens";

export const button = style({
  backgroundColor: themeContract.color.interactive.default,
  color: themeContract.color.background.primary,
  padding: spacing[4],
  borderRadius: borderRadius.md,
  fontFamily: themeContract.typography.fontFamily.primary,

  ":hover": {
    backgroundColor: themeContract.color.interactive.hover,
  },

  ":active": {
    backgroundColor: themeContract.color.interactive.pressed,
  },
});

export const card = style({
  backgroundColor: themeContract.color.surface.raised,
  border: `1px solid ${themeContract.color.border.default}`,
  color: themeContract.color.foreground.default,
});
```

**Available semantic colors:**

- `background`: primary, secondary, tertiary, overlay, elevated
- `foreground`: default, muted, subtle, disabled
- `border`: default, muted, strong, focus
- `surface`: raised, sunken
- `interactive`: default, hover, pressed, disabled
- `accent`: default, subtle, strong
- `semantic`: success, error, warning, info (each with Subtle and Strong variants)

### Applying a Theme

Themes are applied via the `ThemeProvider` component (already set up in the root layout):

```tsx
import { ThemeProvider } from "~/ui/ThemeProvider";

export default function Layout({ children }) {
  return <ThemeProvider theme="luxury">{children}</ThemeProvider>;
}
```

### Using Theme Context

```tsx
"use client";

import { useTheme } from "~/ui/ThemeProvider";

export function MyComponent() {
  const { theme } = useTheme();

  return <div>Current theme: {theme}</div>;
}
```

### Media Queries

```typescript
import { style } from "@vanilla-extract/css";
import { mediaQueries } from "~/ui/tokens";

export const responsive = style({
  padding: "1rem",

  "@media": {
    [mediaQueries.tablet]: {
      padding: "2rem",
    },
    [mediaQueries.desktop]: {
      padding: "3rem",
    },
  },
});
```

## Design Tokens

### Semantic-First Architecture

The color system follows a two-tier approach:

1. **Primitive tokens** (internal): Raw color values with descriptive names (e.g., `coral.base`, `stone.dark`)
2. **Semantic tokens** (public): Purpose-driven colors that map to primitives (e.g., `background.primary`, `interactive.hover`)

**Always use semantic tokens in components**, never primitives. This ensures your components automatically adapt when themes change.

### Token Usage

```typescript
import { spacing, fontSize, shadows, borderRadius } from "~/ui/tokens";
import { themeContract } from "~/ui/theme.css";

// Shared tokens (theme-agnostic)
spacing[4]; // "1rem"
shadows.md; // Box shadow string
fontSize.xl; // "1.25rem"
borderRadius.lg; // "0.5rem"

// Semantic colors (theme-aware - use these!)
themeContract.color.background.primary; // Adapts to active theme
themeContract.color.interactive.hover; // Different per theme
themeContract.color.semantic.success; // Consistent meaning across themes
```
