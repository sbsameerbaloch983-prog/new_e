"use client";

import React from 'react';
import { motion } from 'framer-motion';
import { 
  Bell, 
  Search, 
  Sun, 
  Moon, 
  Menu,
  ChevronDown
} from 'lucide-react';
import { useTheme } from 'next-themes';
import { cn } from '@/lib/utils';

export function Navbar() {
  const { theme, setTheme } = useTheme();
  const [mounted, setMounted] = React.useState(false);

  React.useEffect(() => {
    setMounted(true);
  }, []);

  if (!mounted) return (
    <header className="h-20 glass-morphism sticky top-0 z-30 px-8 flex items-center justify-between">
      <div className="flex-1" />
      <div className="flex items-center gap-6">
        <div className="w-10 h-10 rounded-xl bg-foreground/5 animate-pulse" />
      </div>
    </header>
  );

  return (
    <header className="h-20 glass-morphism sticky top-0 z-30 px-8 flex items-center justify-between">
      <div className="flex items-center flex-1 max-w-xl relative group">
        <Search className="absolute left-4 text-foreground/40 group-focus-within:text-primary transition-colors" size={18} />
        <input 
          type="text" 
          placeholder="Search for anything..."
          className="w-full bg-background/50 border border-border/50 rounded-2xl py-2.5 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all text-sm font-inter"
        />
      </div>

      <div className="flex items-center gap-6">
        <button 
          onClick={() => setTheme(theme === 'dark' ? 'light' : 'dark')}
          className="p-2.5 rounded-xl hover:bg-primary/10 transition-colors group relative"
        >
          <Sun size={20} className="scale-100 rotate-0 transition-all dark:scale-0 dark:-rotate-90" />
          <Moon size={20} className="absolute top-2.5 scale-0 rotate-90 transition-all dark:scale-100 dark:rotate-0" />
        </button>

        <button className="p-2.5 rounded-xl hover:bg-primary/10 transition-colors relative group">
          <Bell size={20} />
          <span className="absolute top-2 right-2 w-2 h-2 bg-accent rounded-full border-2 border-background" />
        </button>

        <div className="h-8 w-[1px] bg-border/50 mx-2" />

        <button className="flex items-center gap-3 p-1.5 pr-3 rounded-2xl hover:bg-primary/10 transition-all group">
          <div className="w-10 h-10 rounded-xl overflow-hidden shadow-md ring-2 ring-primary/20 group-hover:ring-primary/40 transition-all">
            <img 
              src="https://api.dicebear.com/7.x/avataaars/svg?seed=Felix" 
              alt="User"
              className="w-full h-full object-cover"
            />
          </div>
          <div className="flex flex-col items-start">
            <span className="text-sm font-bold font-outfit leading-tight">Alex Rivera</span>
            <span className="text-xs text-foreground/40">Super Admin</span>
          </div>
          <ChevronDown size={14} className="text-foreground/40 group-hover:text-primary transition-colors" />
        </button>
      </div>
    </header>
  );
}
