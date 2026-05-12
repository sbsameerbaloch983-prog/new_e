"use client";

import React from 'react';
import { motion } from 'framer-motion';
import { TrendingUp, TrendingDown, LucideIcon } from 'lucide-react';
import { cn } from '@/lib/utils';

interface StatCardProps {
  title: string;
  value: string;
  change: string;
  isPositive: boolean;
  icon: LucideIcon;
  color: 'primary' | 'secondary' | 'accent' | 'emerald';
}

const colorMap = {
  primary: 'from-primary/20 to-primary/5 text-primary',
  secondary: 'from-secondary/20 to-secondary/5 text-secondary',
  accent: 'from-accent/20 to-accent/5 text-accent',
  emerald: 'from-emerald-500/20 to-emerald-500/5 text-emerald-500',
};

export function StatCard({ title, value, change, isPositive, icon: Icon, color }: StatCardProps) {
  return (
    <motion.div
      whileHover={{ y: -5 }}
      className="glass-card p-6 rounded-3xl relative overflow-hidden group"
    >
      <div className={cn(
        "absolute -right-4 -top-4 w-24 h-24 rounded-full bg-gradient-to-br opacity-10 group-hover:opacity-20 transition-opacity",
        colorMap[color]
      )} />
      
      <div className="flex justify-between items-start mb-4">
        <div className={cn(
          "p-3 rounded-2xl bg-gradient-to-br shadow-inner",
          colorMap[color]
        )}>
          <Icon size={24} />
        </div>
        
        <div className={cn(
          "flex items-center gap-1 text-sm font-bold px-2 py-1 rounded-lg",
          isPositive ? "bg-emerald-500/10 text-emerald-500" : "bg-rose-500/10 text-rose-500"
        )}>
          {isPositive ? <TrendingUp size={14} /> : <TrendingDown size={14} />}
          {change}
        </div>
      </div>
      
      <div className="flex flex-col">
        <span className="text-foreground/40 text-sm font-medium font-inter mb-1">{title}</span>
        <span className="text-3xl font-bold font-outfit">{value}</span>
      </div>
    </motion.div>
  );
}
