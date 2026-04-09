'use client'

import { BarChart3, Menu, Database } from 'lucide-react'
import { Button } from '@/components/ui/button'
import Link from 'next/link'
import { usePathname } from 'next/navigation'
import { ThemeToggle } from '../theme-toggle'

export function Header() {
  const pathname = usePathname()

  return (
    <header className="sticky top-0 z-50 w-full border-b bg-background/95 backdrop-blur">
      <div className="flex h-16 items-center justify-between px-8">
        <Link href="/" className="flex items-center gap-2 hover:opacity-80 transition-opacity">
          <BarChart3 className="h-6 w-6" />
          <h1 className="text-xl font-bold">StatsPortal</h1>
        </Link>
        <nav className="hidden md:flex gap-6">
          <Link
            href="/"
            className={`text-sm font-medium transition-colors ${pathname === '/' ? 'text-primary' : 'hover:text-primary'
              }`}
          >
            Dashboard
          </Link>
          <Link
            href="/etl"
            className={`text-sm font-medium transition-colors flex items-center gap-2 ${pathname === '/etl' ? 'text-primary' : 'hover:text-primary'
              }`}
          >
            <Database className="h-4 w-4" />
            ETL
          </Link>
          <a href="#" className="text-sm font-medium hover:text-primary transition-colors">
            Reportes
          </a>
          <a href="#" className="text-sm font-medium hover:text-primary transition-colors">
            Documentación
          </a>
        </nav>
        <ThemeToggle />
        <Button variant="ghost" size="icon" className="md:hidden">
          <Menu className="h-5 w-5" />
        </Button>
      </div>
    </header>
  )
}
