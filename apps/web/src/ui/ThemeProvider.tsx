"use client";

/**
 * Theme Provider
 * Manages theme switching between luxury and admin themes
 */

import { createContext, useContext, ReactNode } from "react";
import { luxuryTheme, adminTheme } from "./theme.css";

export type ThemeType = "luxury" | "admin";

interface ThemeContextType {
  theme: ThemeType;
  themeClass: string;
}

const ThemeContext = createContext<ThemeContextType | undefined>(undefined);

interface ThemeProviderProps {
  children: ReactNode;
  theme: ThemeType;
}

export function ThemeProvider({ children, theme }: ThemeProviderProps) {
  const themeClass = theme === "luxury" ? luxuryTheme : adminTheme;

  return (
    <ThemeContext.Provider value={{ theme, themeClass }}>
      <div className={themeClass}>{children}</div>
    </ThemeContext.Provider>
  );
}

export function useTheme() {
  const context = useContext(ThemeContext);
  if (!context) {
    throw new Error("useTheme must be used within a ThemeProvider");
  }
  return context;
}
