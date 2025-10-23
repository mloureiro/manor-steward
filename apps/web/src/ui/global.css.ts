/**
 * Global Styles
 * Base styles applied across the application
 */

import { globalStyle } from "@vanilla-extract/css";
import { themeContract } from "./theme.css";

// CSS Reset
globalStyle("*, *::before, *::after", {
  boxSizing: "border-box",
  margin: 0,
  padding: 0,
});

// Root and body styles
globalStyle("html", {
  WebkitFontSmoothing: "antialiased",
  MozOsxFontSmoothing: "grayscale",
  textRendering: "optimizeLegibility",
});

globalStyle("body", {
  fontFamily: themeContract.typography.fontFamily.primary,
  color: themeContract.color.foreground.default,
  backgroundColor: themeContract.color.background.primary,
  lineHeight: 1.5,
  minHeight: "100vh",
});

// Headings
globalStyle("h1, h2, h3, h4, h5, h6", {
  fontFamily: themeContract.typography.fontFamily.heading,
  fontWeight: 600,
  lineHeight: 1.25,
});

// Links
globalStyle("a", {
  color: "inherit",
  textDecoration: "none",
});

// Buttons
globalStyle("button", {
  fontFamily: "inherit",
  cursor: "pointer",
  border: "none",
  background: "none",
});

// Form elements
globalStyle("input, textarea, select", {
  fontFamily: "inherit",
  fontSize: "inherit",
});

// Images
globalStyle("img, picture, video, canvas, svg", {
  display: "block",
  maxWidth: "100%",
});

// Remove default list styles
globalStyle("ul, ol", {
  listStyle: "none",
});
