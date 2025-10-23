/**
 * Helper components for displaying design tokens in Storybook
 */

import React from "react";

// Color swatch component
export function ColorSwatch({
  color,
  label,
  value,
}: {
  color: string;
  label: string;
  value?: string;
}) {
  return (
    <div style={{ marginBottom: "1rem" }}>
      <div
        style={{
          width: "100%",
          height: "80px",
          backgroundColor: color,
          borderRadius: "8px",
          border: "1px solid #e5e5e5",
          marginBottom: "0.5rem",
        }}
      />
      <div style={{ fontSize: "14px", fontWeight: 600, marginBottom: "4px" }}>{label}</div>
      {value && (
        <div style={{ fontSize: "12px", color: "#737373", fontFamily: "monospace" }}>{value}</div>
      )}
    </div>
  );
}

// Color grid for displaying color scales
export function ColorGrid({ colors, title }: { colors: Record<string, string>; title?: string }) {
  return (
    <div style={{ marginBottom: "2rem" }}>
      {title && (
        <h4 style={{ marginBottom: "1rem", fontSize: "18px", fontWeight: 600 }}>{title}</h4>
      )}
      <div
        style={{
          display: "grid",
          gridTemplateColumns: "repeat(auto-fill, minmax(140px, 1fr))",
          gap: "1rem",
        }}
      >
        {Object.entries(colors).map(([key, value]) => (
          <ColorSwatch key={key} color={value} label={key} value={value} />
        ))}
      </div>
    </div>
  );
}

// Typography specimen
export function TypeSpecimen({
  family,
  label,
  size = "16px",
  weight = "400",
  style = {},
}: {
  family: string;
  label: string;
  size?: string;
  weight?: string;
  style?: React.CSSProperties;
}) {
  return (
    <div
      style={{ marginBottom: "1.5rem", paddingBottom: "1.5rem", borderBottom: "1px solid #e5e5e5" }}
    >
      <div style={{ fontSize: "12px", color: "#737373", marginBottom: "0.5rem", fontWeight: 600 }}>
        {label}
      </div>
      <div
        style={{
          fontFamily: family,
          fontSize: size,
          fontWeight: weight,
          ...style,
        }}
      >
        The quick brown fox jumps over the lazy dog
      </div>
      <div
        style={{ fontSize: "11px", color: "#a3a3a3", marginTop: "0.5rem", fontFamily: "monospace" }}
      >
        {family}
      </div>
    </div>
  );
}

// Spacing scale display
export function SpacingScale({ spacing }: { spacing: Record<string, string> }) {
  return (
    <div>
      {Object.entries(spacing).map(([key, value]) => (
        <div
          key={key}
          style={{
            display: "flex",
            alignItems: "center",
            marginBottom: "1rem",
            gap: "1rem",
          }}
        >
          <div
            style={{
              minWidth: "80px",
              fontSize: "14px",
              fontWeight: 600,
              fontFamily: "monospace",
            }}
          >
            {key}
          </div>
          <div
            style={{
              width: value,
              height: "32px",
              backgroundColor: "#3b82f6",
              borderRadius: "4px",
            }}
          />
          <div style={{ fontSize: "12px", color: "#737373", fontFamily: "monospace" }}>{value}</div>
        </div>
      ))}
    </div>
  );
}

// Shadow display
export function ShadowDisplay({ shadows }: { shadows: Record<string, string> }) {
  return (
    <div
      style={{
        display: "grid",
        gridTemplateColumns: "repeat(auto-fill, minmax(180px, 1fr))",
        gap: "2rem",
      }}
    >
      {Object.entries(shadows).map(([key, value]) => (
        <div key={key}>
          <div
            style={{
              width: "100%",
              height: "120px",
              backgroundColor: "white",
              borderRadius: "8px",
              boxShadow: value,
              marginBottom: "0.5rem",
              display: "flex",
              alignItems: "center",
              justifyContent: "center",
              fontSize: "14px",
              fontWeight: 600,
            }}
          >
            {key}
          </div>
          <div
            style={{
              fontSize: "11px",
              color: "#737373",
              fontFamily: "monospace",
              wordBreak: "break-all",
            }}
          >
            {value}
          </div>
        </div>
      ))}
    </div>
  );
}

// Border radius display
export function BorderRadiusDisplay({ radii }: { radii: Record<string, string> }) {
  return (
    <div
      style={{
        display: "grid",
        gridTemplateColumns: "repeat(auto-fill, minmax(120px, 1fr))",
        gap: "1.5rem",
      }}
    >
      {Object.entries(radii).map(([key, value]) => (
        <div key={key}>
          <div
            style={{
              width: "100%",
              height: "100px",
              backgroundColor: "#3b82f6",
              borderRadius: value,
              marginBottom: "0.5rem",
              display: "flex",
              alignItems: "center",
              justifyContent: "center",
              fontSize: "12px",
              fontWeight: 600,
              color: "white",
            }}
          >
            {key}
          </div>
          <div
            style={{
              fontSize: "11px",
              color: "#737373",
              fontFamily: "monospace",
              textAlign: "center",
            }}
          >
            {value}
          </div>
        </div>
      ))}
    </div>
  );
}
