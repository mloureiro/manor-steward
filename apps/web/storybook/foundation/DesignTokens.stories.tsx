import type { Meta, StoryObj } from "@storybook/react";
import {
  ColorSwatch,
  ColorGrid,
  TypeSpecimen,
  SpacingScale,
  ShadowDisplay,
  BorderRadiusDisplay,
} from "./TokenDisplay";
import * as luxuryTheme from "../../src/ui/tokens/themes/luxury";
import * as adminTheme from "../../src/ui/tokens/themes/admin";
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

      <h3>Primary & Neutral Colors</h3>
      <ColorGrid colors={luxuryTheme.colors.primary} title="Primary Scale" />
      <ColorGrid colors={luxuryTheme.colors.neutral} title="Neutral Scale (Warm Creams)" />

      <h3>Accent Color</h3>
      <ColorGrid colors={luxuryTheme.colors.accent} title="Accent Scale (Coral/Red)" />

      <h3>Semantic Colors</h3>
      <div
        style={{
          display: "grid",
          gridTemplateColumns: "repeat(auto-fill, minmax(140px, 1fr))",
          gap: "1rem",
          marginBottom: "2rem",
        }}
      >
        <ColorSwatch
          color={luxuryTheme.colors.success[500]}
          label="Success"
          value={luxuryTheme.colors.success[500]}
        />
        <ColorSwatch
          color={luxuryTheme.colors.error[500]}
          label="Error"
          value={luxuryTheme.colors.error[500]}
        />
        <ColorSwatch
          color={luxuryTheme.colors.warning[500]}
          label="Warning"
          value={luxuryTheme.colors.warning[500]}
        />
        <ColorSwatch
          color={luxuryTheme.colors.info[500]}
          label="Info"
          value={luxuryTheme.colors.info[500]}
        />
      </div>

      <h3>Semantic Mappings</h3>
      <p>These are the semantic color roles used in components:</p>
      <div
        style={{
          display: "grid",
          gridTemplateColumns: "repeat(auto-fill, minmax(140px, 1fr))",
          gap: "2rem",
          marginBottom: "2rem",
        }}
      >
        <div>
          <h4 style={{ fontSize: "14px", fontWeight: 600, marginBottom: "0.5rem" }}>Background</h4>
          <ColorSwatch
            color={luxuryTheme.semanticColors.background.primary}
            label="Primary"
            value={luxuryTheme.semanticColors.background.primary}
          />
          <ColorSwatch
            color={luxuryTheme.semanticColors.background.secondary}
            label="Secondary"
            value={luxuryTheme.semanticColors.background.secondary}
          />
          <ColorSwatch
            color={luxuryTheme.semanticColors.background.tertiary}
            label="Tertiary"
            value={luxuryTheme.semanticColors.background.tertiary}
          />
        </div>
        <div>
          <h4 style={{ fontSize: "14px", fontWeight: 600, marginBottom: "0.5rem" }}>Foreground</h4>
          <ColorSwatch
            color={luxuryTheme.semanticColors.foreground.primary}
            label="Primary"
            value={luxuryTheme.semanticColors.foreground.primary}
          />
          <ColorSwatch
            color={luxuryTheme.semanticColors.foreground.secondary}
            label="Secondary"
            value={luxuryTheme.semanticColors.foreground.secondary}
          />
          <ColorSwatch
            color={luxuryTheme.semanticColors.foreground.tertiary}
            label="Tertiary"
            value={luxuryTheme.semanticColors.foreground.tertiary}
          />
        </div>
        <div>
          <h4 style={{ fontSize: "14px", fontWeight: 600, marginBottom: "0.5rem" }}>Border</h4>
          <ColorSwatch
            color={luxuryTheme.semanticColors.border.default}
            label="Default"
            value={luxuryTheme.semanticColors.border.default}
          />
          <ColorSwatch
            color={luxuryTheme.semanticColors.border.hover}
            label="Hover"
            value={luxuryTheme.semanticColors.border.hover}
          />
          <ColorSwatch
            color={luxuryTheme.semanticColors.border.focus}
            label="Focus"
            value={luxuryTheme.semanticColors.border.focus}
          />
        </div>
        <div>
          <h4 style={{ fontSize: "14px", fontWeight: 600, marginBottom: "0.5rem" }}>Interactive</h4>
          <ColorSwatch
            color={luxuryTheme.semanticColors.interactive.default}
            label="Default"
            value={luxuryTheme.semanticColors.interactive.default}
          />
          <ColorSwatch
            color={luxuryTheme.semanticColors.interactive.hover}
            label="Hover"
            value={luxuryTheme.semanticColors.interactive.hover}
          />
          <ColorSwatch
            color={luxuryTheme.semanticColors.interactive.active}
            label="Active"
            value={luxuryTheme.semanticColors.interactive.active}
          />
        </div>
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

      <ColorGrid colors={adminTheme.colors.background} title="Background Colors" />
      <ColorGrid colors={adminTheme.colors.foreground} title="Foreground Colors" />
      <ColorGrid colors={adminTheme.colors.border} title="Border Colors" />
      <ColorGrid colors={adminTheme.colors.interactive} title="Interactive Colors" />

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
          color={adminTheme.colors.semantic.success}
          label="Success"
          value={adminTheme.colors.semantic.success}
        />
        <ColorSwatch
          color={adminTheme.colors.semantic.error}
          label="Error"
          value={adminTheme.colors.semantic.error}
        />
        <ColorSwatch
          color={adminTheme.colors.semantic.warning}
          label="Warning"
          value={adminTheme.colors.semantic.warning}
        />
        <ColorSwatch
          color={adminTheme.colors.semantic.info}
          label="Info"
          value={adminTheme.colors.semantic.info}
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
        family={luxuryTheme.fontFamily.serif}
        label="Serif (Headings & Branding)"
        size="32px"
        weight="600"
      />

      <TypeSpecimen
        family={luxuryTheme.fontFamily.sans}
        label="Sans-serif (Body & UI)"
        size="16px"
        weight="400"
      />

      <TypeSpecimen
        family={luxuryTheme.fontFamily.mono}
        label="Monospace (Code)"
        size="14px"
        weight="400"
      />

      <h3>Type Scale</h3>
      <TypeSpecimen
        family={luxuryTheme.fontFamily.serif}
        label="Display"
        size={luxuryTheme.fontSize["6xl"]}
        weight={luxuryTheme.fontWeight.light}
      />
      <TypeSpecimen
        family={luxuryTheme.fontFamily.serif}
        label="H1"
        size={luxuryTheme.fontSize["4xl"]}
        weight={luxuryTheme.fontWeight.semibold}
      />
      <TypeSpecimen
        family={luxuryTheme.fontFamily.serif}
        label="H2"
        size={luxuryTheme.fontSize["3xl"]}
        weight={luxuryTheme.fontWeight.semibold}
      />
      <TypeSpecimen
        family={luxuryTheme.fontFamily.serif}
        label="H3"
        size={luxuryTheme.fontSize["2xl"]}
        weight={luxuryTheme.fontWeight.semibold}
      />
      <TypeSpecimen
        family={luxuryTheme.fontFamily.sans}
        label="H4"
        size={luxuryTheme.fontSize.xl}
        weight={luxuryTheme.fontWeight.semibold}
      />
      <TypeSpecimen
        family={luxuryTheme.fontFamily.sans}
        label="Body"
        size={luxuryTheme.fontSize.base}
        weight={luxuryTheme.fontWeight.normal}
      />
      <TypeSpecimen
        family={luxuryTheme.fontFamily.sans}
        label="Body Small"
        size={luxuryTheme.fontSize.sm}
        weight={luxuryTheme.fontWeight.normal}
      />
      <TypeSpecimen
        family={luxuryTheme.fontFamily.sans}
        label="Caption"
        size={luxuryTheme.fontSize.xs}
        weight={luxuryTheme.fontWeight.normal}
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
        family={adminTheme.fontFamily.sans}
        label="Sans-serif (All Text)"
        size="16px"
        weight="400"
      />

      <TypeSpecimen
        family={adminTheme.fontFamily.mono}
        label="Monospace (Code)"
        size="14px"
        weight="400"
      />

      <h3>Type Scale</h3>
      <TypeSpecimen
        family={adminTheme.fontFamily.sans}
        label="H1"
        size={adminTheme.fontSize["4xl"]}
        weight={adminTheme.fontWeight.bold}
      />
      <TypeSpecimen
        family={adminTheme.fontFamily.sans}
        label="H2"
        size={adminTheme.fontSize["3xl"]}
        weight={adminTheme.fontWeight.bold}
      />
      <TypeSpecimen
        family={adminTheme.fontFamily.sans}
        label="H3"
        size={adminTheme.fontSize["2xl"]}
        weight={adminTheme.fontWeight.semibold}
      />
      <TypeSpecimen
        family={adminTheme.fontFamily.sans}
        label="H4"
        size={adminTheme.fontSize.xl}
        weight={adminTheme.fontWeight.semibold}
      />
      <TypeSpecimen
        family={adminTheme.fontFamily.sans}
        label="Body"
        size={adminTheme.fontSize.base}
        weight={adminTheme.fontWeight.normal}
      />
      <TypeSpecimen
        family={adminTheme.fontFamily.sans}
        label="Body Small"
        size={adminTheme.fontSize.sm}
        weight={adminTheme.fontWeight.normal}
      />
      <TypeSpecimen
        family={adminTheme.fontFamily.sans}
        label="Caption"
        size={adminTheme.fontSize.xs}
        weight={adminTheme.fontWeight.normal}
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
        {`import { luxuryTheme, adminTheme } from "@/ui/tokens";

// Access theme-specific colors directly
const luxuryAccent = luxuryTheme.colors.accent[500];
const adminPrimary = adminTheme.colors.semantic.info;`}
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
