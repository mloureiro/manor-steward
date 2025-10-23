import type { Meta, StoryObj } from "@storybook/react";
import {
  ColorSwatch,
  ColorGrid,
  TypeSpecimen,
  SpacingScale,
  ShadowDisplay,
  BorderRadiusDisplay,
} from "./TokenDisplay";
import {
  colors as luxuryColors,
  fontFamily as luxuryFontFamily,
  fontSize as luxuryFontSize,
  fontWeight as luxuryFontWeight,
} from "../../src/ui/tokens/themes/luxury";
import {
  colors as adminColors,
  fontFamily as adminFontFamily,
  fontSize as adminFontSize,
  fontWeight as adminFontWeight,
} from "../../src/ui/tokens/themes/admin";
import { spacing, shadows, borderRadius, borderWidth } from "../../src/ui/tokens";

const meta = {
  title: "Foundation/Design Tokens",
  parameters: {
    layout: "padded",
    docs: {
      description: {
        component:
          "The ManorSteward design system is built on a comprehensive set of design tokens that ensure consistency across all interfaces. Our dual-theme architecture supports both luxury (user-facing) and admin (backoffice) experiences.",
      },
    },
  },
} satisfies Meta;

export default meta;
type Story = StoryObj<typeof meta>;

// Colors Section
export const LuxuryColors: Story = {
  render: () => (
    <div>
      <h2>Luxury Theme Colors</h2>
      <p>
        The luxury theme uses a warm, sophisticated palette with cream backgrounds and coral
        accents, creating an elegant and understated aesthetic.
      </p>

      <ColorGrid colors={luxuryColors.background} title="Background Colors" />
      <ColorGrid colors={luxuryColors.foreground} title="Foreground Colors" />
      <ColorGrid colors={luxuryColors.border} title="Border Colors" />
      <ColorGrid colors={luxuryColors.interactive} title="Interactive Colors" />
      <ColorGrid colors={luxuryColors.accent} title="Accent Colors" />

      <h3>Semantic States</h3>
      <div
        style={{
          display: "grid",
          gridTemplateColumns: "repeat(auto-fill, minmax(140px, 1fr))",
          gap: "1rem",
          marginBottom: "2rem",
        }}
      >
        <ColorSwatch
          color={luxuryColors.semantic.success}
          label="Success"
          value={luxuryColors.semantic.success}
        />
        <ColorSwatch
          color={luxuryColors.semantic.error}
          label="Error"
          value={luxuryColors.semantic.error}
        />
        <ColorSwatch
          color={luxuryColors.semantic.warning}
          label="Warning"
          value={luxuryColors.semantic.warning}
        />
        <ColorSwatch
          color={luxuryColors.semantic.info}
          label="Info"
          value={luxuryColors.semantic.info}
        />
      </div>
    </div>
  ),
  parameters: {
    docs: {
      description: {
        story: "Luxury theme color palette and semantic mappings",
      },
    },
  },
};

export const AdminColors: Story = {
  render: () => (
    <div>
      <h2>Admin Theme Colors</h2>
      <p>
        The admin theme uses a cool, functional palette with grays and blues, optimized for clarity
        and efficiency.
      </p>

      <ColorGrid colors={adminColors.background} title="Background Colors" />
      <ColorGrid colors={adminColors.foreground} title="Foreground Colors" />
      <ColorGrid colors={adminColors.border} title="Border Colors" />
      <ColorGrid colors={adminColors.interactive} title="Interactive Colors" />

      <h3>Semantic States</h3>
      <div
        style={{
          display: "grid",
          gridTemplateColumns: "repeat(auto-fill, minmax(140px, 1fr))",
          gap: "1rem",
          marginBottom: "2rem",
        }}
      >
        <ColorSwatch
          color={adminColors.semantic.success}
          label="Success"
          value={adminColors.semantic.success}
        />
        <ColorSwatch
          color={adminColors.semantic.error}
          label="Error"
          value={adminColors.semantic.error}
        />
        <ColorSwatch
          color={adminColors.semantic.warning}
          label="Warning"
          value={adminColors.semantic.warning}
        />
        <ColorSwatch
          color={adminColors.semantic.info}
          label="Info"
          value={adminColors.semantic.info}
        />
      </div>
    </div>
  ),
  parameters: {
    docs: {
      description: {
        story: "Admin theme color palette and semantic states",
      },
    },
  },
};

// Typography Section
export const LuxuryTypography: Story = {
  render: () => (
    <div>
      <h2>Luxury Theme Typography</h2>
      <p>
        The luxury theme pairs elegant serif fonts for headings with a refined sans-serif for body
        text and UI elements.
      </p>

      <TypeSpecimen
        family={luxuryFontFamily.serif}
        label="Serif (Headings & Branding)"
        size="32px"
        weight="600"
      />

      <TypeSpecimen
        family={luxuryFontFamily.sans}
        label="Sans-serif (Body & UI)"
        size="16px"
        weight="400"
      />

      <TypeSpecimen
        family={luxuryFontFamily.mono}
        label="Monospace (Code)"
        size="14px"
        weight="400"
      />

      <h3>Type Scale</h3>
      <TypeSpecimen
        family={luxuryFontFamily.serif}
        label="Display"
        size={luxuryFontSize["6xl"]}
        weight={luxuryFontWeight.light}
      />
      <TypeSpecimen
        family={luxuryFontFamily.serif}
        label="H1"
        size={luxuryFontSize["4xl"]}
        weight={luxuryFontWeight.semibold}
      />
      <TypeSpecimen
        family={luxuryFontFamily.serif}
        label="H2"
        size={luxuryFontSize["3xl"]}
        weight={luxuryFontWeight.semibold}
      />
      <TypeSpecimen
        family={luxuryFontFamily.serif}
        label="H3"
        size={luxuryFontSize["2xl"]}
        weight={luxuryFontWeight.semibold}
      />
      <TypeSpecimen
        family={luxuryFontFamily.sans}
        label="H4"
        size={luxuryFontSize.xl}
        weight={luxuryFontWeight.semibold}
      />
      <TypeSpecimen
        family={luxuryFontFamily.sans}
        label="Body"
        size={luxuryFontSize.base}
        weight={luxuryFontWeight.normal}
      />
      <TypeSpecimen
        family={luxuryFontFamily.sans}
        label="Body Small"
        size={luxuryFontSize.sm}
        weight={luxuryFontWeight.normal}
      />
      <TypeSpecimen
        family={luxuryFontFamily.sans}
        label="Caption"
        size={luxuryFontSize.xs}
        weight={luxuryFontWeight.normal}
      />
    </div>
  ),
  parameters: {
    docs: {
      description: {
        story: "Luxury theme typography system with serif headings and sans-serif body text",
      },
    },
  },
};

export const AdminTypography: Story = {
  render: () => (
    <div>
      <h2>Admin Theme Typography</h2>
      <p>
        The admin theme uses a consistent sans-serif throughout for a modern, functional interface.
      </p>

      <TypeSpecimen
        family={adminFontFamily.sans}
        label="Sans-serif (All Text)"
        size="16px"
        weight="400"
      />

      <TypeSpecimen
        family={adminFontFamily.mono}
        label="Monospace (Code)"
        size="14px"
        weight="400"
      />

      <h3>Type Scale</h3>
      <TypeSpecimen
        family={adminFontFamily.sans}
        label="H1"
        size={adminFontSize["4xl"]}
        weight={adminFontWeight.bold}
      />
      <TypeSpecimen
        family={adminFontFamily.sans}
        label="H2"
        size={adminFontSize["3xl"]}
        weight={adminFontWeight.bold}
      />
      <TypeSpecimen
        family={adminFontFamily.sans}
        label="H3"
        size={adminFontSize["2xl"]}
        weight={adminFontWeight.semibold}
      />
      <TypeSpecimen
        family={adminFontFamily.sans}
        label="H4"
        size={adminFontSize.xl}
        weight={adminFontWeight.semibold}
      />
      <TypeSpecimen
        family={adminFontFamily.sans}
        label="Body"
        size={adminFontSize.base}
        weight={adminFontWeight.normal}
      />
      <TypeSpecimen
        family={adminFontFamily.sans}
        label="Body Small"
        size={adminFontSize.sm}
        weight={adminFontWeight.normal}
      />
      <TypeSpecimen
        family={adminFontFamily.sans}
        label="Caption"
        size={adminFontSize.xs}
        weight={adminFontWeight.normal}
      />
    </div>
  ),
  parameters: {
    docs: {
      description: {
        story: "Admin theme typography with consistent sans-serif fonts throughout",
      },
    },
  },
};

// Spacing Section
export const Spacing: Story = {
  render: () => (
    <div>
      <h2>Spacing</h2>
      <p>
        Our spacing system is based on a 4px base unit, providing consistent rhythm throughout the
        interface.
      </p>
      <SpacingScale spacing={spacing} />
    </div>
  ),
  parameters: {
    docs: {
      description: {
        story: "Spacing scale based on 4px increments",
      },
    },
  },
};

// Shadows Section
export const Shadows: Story = {
  render: () => (
    <div>
      <h2>Shadows</h2>
      <p>Shadows create depth and hierarchy in the interface.</p>
      <div style={{ padding: "2rem", backgroundColor: "#f5f5f5", borderRadius: "8px" }}>
        <ShadowDisplay shadows={shadows} />
      </div>
    </div>
  ),
  parameters: {
    docs: {
      description: {
        story: "Box shadow variations for creating depth",
      },
    },
  },
};

// Borders Section
export const Borders: Story = {
  render: () => (
    <div>
      <h2>Border Radius</h2>
      <BorderRadiusDisplay radii={borderRadius} />

      <h2 style={{ marginTop: "3rem" }}>Border Width</h2>
      <div style={{ marginTop: "2rem" }}>
        {Object.entries(borderWidth).map(([key, value]) => (
          <div key={key} style={{ marginBottom: "1rem" }}>
            <div style={{ fontSize: "14px", fontWeight: 600, marginBottom: "0.5rem" }}>
              {key}: {value}
            </div>
            <div
              style={{
                width: "200px",
                height: "40px",
                border: `${value} solid #3b82f6`,
                borderRadius: "4px",
              }}
            />
          </div>
        ))}
      </div>
    </div>
  ),
  parameters: {
    docs: {
      description: {
        story: "Border radius and width tokens",
      },
    },
  },
};

// Usage Documentation
export const Usage: Story = {
  render: () => (
    <div>
      <h2>Usage in Code</h2>

      <h3>Using Theme Tokens</h3>
      <pre
        style={{
          backgroundColor: "#f5f5f5",
          padding: "1rem",
          borderRadius: "8px",
          overflow: "auto",
        }}
      >
        {`import { style } from "@vanilla-extract/css";
import { themeContract } from "@/ui/theme.css";

export const button = style({
  backgroundColor: themeContract.color.interactive.default,
  color: themeContract.color.background.primary,
  fontFamily: themeContract.typography.fontFamily.primary,

  ":hover": {
    backgroundColor: themeContract.color.interactive.hover,
  },
});`}
      </pre>

      <h3>Using Shared Tokens</h3>
      <pre
        style={{
          backgroundColor: "#f5f5f5",
          padding: "1rem",
          borderRadius: "8px",
          overflow: "auto",
        }}
      >
        {`import { style } from "@vanilla-extract/css";
import { spacing, borderRadius, shadows } from "@/ui/tokens";

export const card = style({
  padding: spacing[6],
  borderRadius: borderRadius.lg,
  boxShadow: shadows.md,
});`}
      </pre>

      <h3>Using Theme-Specific Tokens</h3>
      <pre
        style={{
          backgroundColor: "#f5f5f5",
          padding: "1rem",
          borderRadius: "8px",
          overflow: "auto",
        }}
      >
        {`import { colors as luxuryColors } from "@/ui/tokens/themes/luxury";
import { colors as adminColors } from "@/ui/tokens/themes/admin";

// Access theme-specific colors directly
const luxuryAccent = luxuryColors.accent.default;
const adminPrimary = adminColors.semantic.info;`}
      </pre>
    </div>
  ),
  parameters: {
    docs: {
      description: {
        story: "Code examples for using design tokens in your components",
      },
    },
  },
};
