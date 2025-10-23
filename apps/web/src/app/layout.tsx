import type { Metadata } from "next";
import { ThemeProvider } from "~/ui/ThemeProvider";
import "~/ui/global.css";

export const metadata: Metadata = {
  title: "ManorSteward",
  description: "Content Management System",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="en">
      <body>
        <ThemeProvider theme="luxury">{children}</ThemeProvider>
      </body>
    </html>
  );
}
