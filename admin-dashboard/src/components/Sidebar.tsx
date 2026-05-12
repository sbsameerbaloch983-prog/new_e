"use client";

import React, { useState } from 'react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';
import { motion, AnimatePresence } from 'framer-motion';
import { 
  LayoutDashboard, 
  ShoppingBag, 
  Users, 
  BarChart3, 
  Image as ImageIcon, 
  Settings, 
  Package, 
  ChevronLeft, 
  ChevronRight,
  LogOut,
  Bell,
  Search
} from 'lucide-react';
import { cn } from '@/lib/utils';
import { useRouter } from 'next/navigation';
import { api } from '@/lib/api-service';

const navItems = [
  { name: 'Dashboard', icon: LayoutDashboard, href: '/' },
  { name: 'Products', icon: Package, href: '/products' },
  { name: 'Orders', icon: ShoppingBag, href: '/orders' },
  { name: 'Customers', icon: Users, href: '/customers' },
  { name: 'Analytics', icon: BarChart3, href: '/analytics' },
  { name: 'Media', icon: ImageIcon, href: '/media' },
  { name: 'Settings', icon: Settings, href: '/settings' },
];

export function Sidebar() {
  const [isCollapsed, setIsCollapsed] = useState(false);
  const pathname = usePathname();
  const router = useRouter();

  const handleLogout = async () => {
    try {
      await api.auth.logout();
    } catch (err) {
      console.error("Logout error:", err);
    } finally {
      localStorage.removeItem('admin_token');
      localStorage.removeItem('admin_user');
      router.push('/login');
    }
  };

  return (
    <motion.aside
      initial={false}
      animate={{ width: isCollapsed ? 80 : 280 }}
      className="relative z-40 flex flex-col h-screen border-r glass-morphism bg-card/30"
    >
      <div className="flex items-center justify-between h-20 px-6">
        <AnimatePresence mode="wait">
          {!isCollapsed && (
            <motion.div
              initial={{ opacity: 0, x: -20 }}
              animate={{ opacity: 1, x: 0 }}
              exit={{ opacity: 0, x: -20 }}
              className="flex items-center gap-2"
            >
              <div className="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white font-bold shadow-lg shadow-primary/20">
                S
              </div>
              <span className="text-xl font-bold font-outfit bg-clip-text text-transparent bg-gradient-to-r from-foreground to-foreground/70">
                Starluxe
              </span>
            </motion.div>
          )}
        </AnimatePresence>
        
        <button
          onClick={() => setIsCollapsed(!isCollapsed)}
          className="p-2 rounded-lg hover:bg-primary/10 transition-colors"
        >
          {isCollapsed ? <ChevronRight size={20} /> : <ChevronLeft size={20} />}
        </button>
      </div>

      <nav className="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        {navItems.map((item) => {
          const isActive = pathname === item.href;
          return (
            <Link key={item.name} href={item.href}>
              <motion.div
                whileHover={{ x: 4 }}
                className={cn(
                  "flex items-center gap-4 px-4 py-3 rounded-xl transition-all duration-200 group relative",
                  isActive 
                    ? "bg-primary text-white shadow-lg shadow-primary/30" 
                    : "text-foreground/60 hover:bg-primary/5 hover:text-foreground"
                )}
              >
                <item.icon size={22} className={cn(
                  "flex-shrink-0 transition-transform group-hover:scale-110",
                  isActive ? "text-white" : "text-foreground/60 group-hover:text-primary"
                )} />
                
                {!isCollapsed && (
                  <motion.span
                    initial={{ opacity: 0 }}
                    animate={{ opacity: 1 }}
                    className="font-medium font-inter"
                  >
                    {item.name}
                  </motion.span>
                )}

                {isActive && !isCollapsed && (
                  <motion.div
                    layoutId="activeIndicator"
                    className="absolute right-2 w-1.5 h-1.5 rounded-full bg-white"
                  />
                )}
              </motion.div>
            </Link>
          );
        })}
      </nav>

      <div className="p-4 mt-auto border-t border-border/50">
        <button 
          onClick={handleLogout}
          className={cn(
            "flex items-center gap-4 px-4 py-3 w-full rounded-xl text-foreground/60 hover:bg-accent/10 hover:text-accent transition-all duration-200",
            isCollapsed ? "justify-center" : ""
          )}
        >
          <LogOut size={22} />
          {!isCollapsed && <span className="font-medium">Logout</span>}
        </button>
      </div>
    </motion.aside>
  );
}
