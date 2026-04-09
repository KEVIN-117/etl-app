"use client";

import { dashboardStats } from "@/mock-data/dashboard";
import { HugeiconsIcon, IconSvgElement } from "@hugeicons/react";
import {
  DollarSquareIcon,
  UserGroupIcon,
  Comment01Icon,
  Building02Icon,
  ArrowUpRightIcon,
  ArrowDownRightIcon,
} from "@hugeicons/core-free-icons";
import { cn } from "@/lib/utils";
import { Skeleton } from "../ui/skeleton";
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card'

const stats = [
  {
    title: "Generated Revenue",
    value: dashboardStats.generatedRevenue.value,
    change: dashboardStats.generatedRevenue.change,
    icon: DollarSquareIcon,
    trend: "up" as const,
    isLoading: false,
    description: "Generated Revenue"
  },
  {
    title: "Signed Clients",
    value: dashboardStats.signedClients.value,
    change: dashboardStats.signedClients.change,
    icon: UserGroupIcon,
    trend: "down" as const,
    isLoading: false,
    description: "Signed Clients"
  },
  {
    title: "Total Leads",
    value: dashboardStats.totalLeads.value,
    change: dashboardStats.totalLeads.change,
    icon: Comment01Icon,
    trend: "up" as const,
    extra: { active: dashboardStats.teamMembers.activeCount },
    isLoading: false,
    description: "Total Leads"
  },
  {
    title: "Team Members",
    value: dashboardStats.teamMembers.value,
    extra: { active: dashboardStats.teamMembers.activeCount },
    icon: Building02Icon,
    isLoading: false,
    description: "Team Members"
  },
];

type IconSvgObject = ([string, {
  [key: string]: string | number;
}])[] | readonly (readonly [string, {
  readonly [key: string]: string | number;
}])[];
interface Stat {
  title: string;
  value: string;
  change?: number;
  icon: IconSvgObject;
  trend?: "up" | "down";
  extra?: { active: number };
  isLoading: boolean
  description?: string
}

export function StatCard({ stat }: { stat: Stat }) {
  if (stat.isLoading) {
    return (
      <Card>
        <CardHeader className="flex items-center justify-between mb-3">
          <Skeleton className="h-full w-full" />
          <Skeleton className="size-4" />
        </CardHeader>
        <CardContent className="flex items-center justify-between gap-1">
          <Skeleton className="h-full w-[60%]" />
          <div className="h-9 w-px bg-border" />
          <Skeleton className="h-full w-[30%]" />
        </CardContent>
        <CardFooter className="flex items-center justify-between">
          <Skeleton className="h-5 w-full" />
        </CardFooter>
      </Card>
    )
  }
  return (
    <Card
      className="bg-card text-card-foreground rounded-xl border p-4"
    >
      <CardHeader className="flex items-center justify-between mb-3">
        <span className="text-sm font-medium">{stat.title}</span>
        <HugeiconsIcon icon={stat.icon} className="size-4 text-muted-foreground" />
      </CardHeader>

      <CardContent className="bg-muted/50 dark:bg-neutral-800/50 border rounded-lg p-4">
        <div className="flex items-center justify-between">
          <span className="text-2xl sm:text-3xl font-medium tracking-tight">
            {stat.value}
          </span>

          <div className="flex items-center gap-3">
            {stat.change !== undefined && stat.trend ? (
              <div className="h-9 w-px bg-border" />
            ) : stat.extra && (
              <div className="h-9 w-px bg-border" />
            )}
            {stat.change !== undefined && stat.trend ? (
              <div
                className={cn(
                  "flex items-center gap-1.5",
                  stat.trend === "up" ? "text-green-400" : "text-pink-400"
                )}
                style={{
                  textShadow:
                    stat.trend === "up"
                      ? "0 1px 6px rgba(68, 255, 118, 0.25)"
                      : "0 1px 6px rgba(255, 68, 193, 0.25)",
                }}
              >
                {stat.trend === "up" ? (
                  <HugeiconsIcon icon={ArrowUpRightIcon} className="size-3.5" />
                ) : (
                  <HugeiconsIcon icon={ArrowDownRightIcon} className="size-3.5" />
                )}
                <span className="text-sm font-medium">{stat.change}%</span>
              </div>
            ) : stat.extra ? (
              <div className="text-sm font-medium">
                <span className="text-foreground">{stat.extra.active}</span>{" "}
                <span className="text-muted-foreground">Active</span>
              </div>
            ) : null}
          </div>
        </div>
      </CardContent>
      <CardFooter className="flex items-center justify-between">
        {stat.description && (
          <p className="text-sm text-muted-foreground mt-2">{stat.description}</p>
        )}
      </CardFooter>
    </Card>
  )
}

export function StatsCards() {
  return (
    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      {stats.map((stat, index) => (
        <StatCard key={index} stat={stat} />
      ))}
    </div>
  );
}

