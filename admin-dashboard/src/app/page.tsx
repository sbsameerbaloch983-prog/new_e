"use client";

import React, { useState, useEffect } from 'react';
import { DashboardLayout } from '@/components/DashboardLayout';
import { StatCard } from '@/components/StatCard';
import { 
  DollarSign, 
  Users, 
  ShoppingBag, 
  Activity,
  ArrowUpRight,
  MoreVertical,
  Loader2
} from 'lucide-react';
import { 
  AreaChart, 
  Area, 
  XAxis, 
  YAxis, 
  CartesianGrid, 
  Tooltip, 
  ResponsiveContainer 
} from 'recharts';
import { api } from '@/lib/api-service';

export default function Home() {
  const [stats, setStats] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    loadStats();
  }, []);

  const loadStats = async () => {
    try {
      setLoading(true);
      const data = await api.dashboard.getStats();
      setStats(data);
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <DashboardLayout>
        <div className="flex flex-col items-center justify-center py-40 gap-4">
          <Loader2 className="w-12 h-12 text-primary animate-spin" />
          <p className="text-foreground/40 font-inter animate-pulse">Initializing neural analytics...</p>
        </div>
      </DashboardLayout>
    );
  }

  return (
    <DashboardLayout>
      <div className="flex flex-col gap-8">
        {/* Welcome Section */}
        <div className="flex justify-between items-end">
          <div>
            <h1 className="text-4xl font-bold font-outfit mb-2">Neural Overview</h1>
            <p className="text-foreground/40 font-inter">Welcome back, Admin. Here's your system status today.</p>
          </div>
          <div className="flex gap-4">
            <button className="px-6 py-3 rounded-2xl border border-border/50 hover:bg-card/50 transition-colors font-medium">
              Export
            </button>
            <button className="px-6 py-3 rounded-2xl bg-primary text-white hover:bg-primary-hover shadow-lg shadow-primary/30 transition-all font-medium">
              Refresh
            </button>
          </div>
        </div>

        {/* Stats Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <StatCard 
            title="Total Revenue" 
            value={`$${stats?.totalRevenue?.toLocaleString() || '0'}`} 
            change="+12.5%" 
            isPositive={true} 
            icon={DollarSign} 
            color="primary" 
          />
          <StatCard 
            title="Total Customers" 
            value={stats?.totalCustomers?.toString() || '0'} 
            change="+18.2%" 
            isPositive={true} 
            icon={Users} 
            color="secondary" 
          />
          <StatCard 
            title="System Orders" 
            value={stats?.totalOrders?.toString() || '0'} 
            change="-4.3%" 
            isPositive={false} 
            icon={ShoppingBag} 
            color="accent" 
          />
          <StatCard 
            title="Network Load" 
            value="4.2%" 
            change="+2.1%" 
            isPositive={true} 
            icon={Activity} 
            color="emerald" 
          />
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
          {/* Main Chart */}
          <div className="lg:col-span-2 glass-card rounded-3xl p-8">
            <div className="flex justify-between items-center mb-8">
              <div>
                <h3 className="text-xl font-bold font-outfit">Revenue Performance</h3>
                <p className="text-sm text-foreground/40">Real-time revenue tracking across neural nodes</p>
              </div>
              <button className="p-2 rounded-xl hover:bg-foreground/5">
                <MoreVertical size={20} />
              </button>
            </div>
            
            <div className="h-[350px] w-full">
              <ResponsiveContainer width="100%" height="100%">
                <AreaChart data={stats?.revenueData || []}>
                  <defs>
                    <linearGradient id="colorRevenue" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="5%" stopColor="#6366f1" stopOpacity={0.3}/>
                      <stop offset="95%" stopColor="#6366f1" stopOpacity={0}/>
                    </linearGradient>
                  </defs>
                  <CartesianGrid strokeDasharray="3 3" vertical={false} stroke="rgba(255,255,255,0.05)" />
                  <XAxis 
                    dataKey="month" 
                    axisLine={false} 
                    tickLine={false} 
                    tick={{ fill: 'rgba(255,255,255,0.4)', fontSize: 12 }} 
                    dy={10}
                  />
                  <YAxis 
                    axisLine={false} 
                    tickLine={false} 
                    tick={{ fill: 'rgba(255,255,255,0.4)', fontSize: 12 }} 
                  />
                  <Tooltip 
                    contentStyle={{ 
                      backgroundColor: 'rgba(15, 23, 42, 0.9)', 
                      borderRadius: '16px', 
                      border: '1px solid rgba(255,255,255,0.1)',
                      backdropFilter: 'blur(10px)'
                    }} 
                  />
                  <Area 
                    type="monotone" 
                    dataKey="total" 
                    stroke="#6366f1" 
                    strokeWidth={3}
                    fillOpacity={1} 
                    fill="url(#colorRevenue)" 
                  />
                </AreaChart>
              </ResponsiveContainer>
            </div>
          </div>

          {/* Recent Activity / Side List */}
          <div className="glass-card rounded-3xl p-8">
            <h3 className="text-xl font-bold font-outfit mb-6">Recent Transmissions</h3>
            <div className="space-y-6">
              {(stats?.recentOrders || []).map((order: any, i: number) => (
                <div key={order.id} className="flex items-center justify-between group cursor-pointer">
                  <div className="flex items-center gap-4">
                    <div className="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary font-bold overflow-hidden">
                      <img src={`https://api.dicebear.com/7.x/avataaars/svg?seed=order${order.id}`} alt="User" />
                    </div>
                    <div>
                      <h4 className="text-sm font-bold font-outfit">#{order.order_number || order.id}</h4>
                      <p className="text-xs text-foreground/40">{new Date(order.created_at).toLocaleTimeString()}</p>
                    </div>
                  </div>
                  <div className="text-right">
                    <span className="text-sm font-bold text-emerald-500">+${parseFloat(order.total_amount).toLocaleString()}</span>
                    <ArrowUpRight size={14} className="text-foreground/20 group-hover:text-emerald-500 transition-colors ml-auto" />
                  </div>
                </div>
              ))}
            </div>
            <button className="w-full mt-8 py-3 rounded-2xl bg-foreground/5 hover:bg-foreground/10 transition-colors text-sm font-medium">
              View All Transmissions
            </button>
          </div>
        </div>
      </div>
    </DashboardLayout>
  );
}
