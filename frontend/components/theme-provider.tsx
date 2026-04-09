'use client'

import {
  ThemeProvider as NextThemesProvider,
  type ThemeProviderProps,
} from 'next-themes'
import { SidebarProvider } from './ui/sidebar'
import { DashboardSidebar } from './core/sidebar'
import { Header } from './dashboard/header'

// Suppress the React 19 warning for the script tag injected by next-themes
if (typeof window !== 'undefined' && process.env.NODE_ENV === 'development') {
  const originalConsoleError = console.error;
  console.error = (...args: any[]) => {
    if (typeof args[0] === 'string' && args[0].includes('Encountered a script tag')) {
      return;
    }
    originalConsoleError.apply(console, args);
  };
}

export function ThemeProvider({ children, ...props }: ThemeProviderProps) {
  return <NextThemesProvider {...props}>
    <SidebarProvider className="bg-sidebar">
      <DashboardSidebar />
      <div className="flex flex-col flex-1">
        <Header />
        {children}
      </div>
    </SidebarProvider>
  </NextThemesProvider>
}
