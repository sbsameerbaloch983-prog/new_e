"use client";

import React from 'react';
import { DashboardLayout } from '@/components/DashboardLayout';
import { 
  BarChart3, 
  TrendingUp, 
  Users, 
  ShoppingBag, 
  DollarSign,
  ArrowUpRight,
  ArrowDownRight,
  PieChart as PieChartIcon,
  Calendar
} from 'lucide-react';
import { 
  AreaChart, 
  Area, 
  BarChart, 
  Bar, 
  XAxis, 
  YAxis, 
  CartesianGrid, 
  Tooltip, 
  ResponsiveContainer,
  PieChart,
  Pie,
  Cell
} from 'recharts';

const data = [
  { name: 'Mon', revenue: 4000, orders: 24 },
  { name: 'Tue', revenue: 3000, orders: 18 },
  { name: 'Wed', revenue: 5000, orders: 38 },
  { name: 'Thu', revenue: 4500, orders: 30 },
  { name: 'Fri', revenue: 6000, orders: 45 },
  { name: 'Sat', revenue: 5500, orders: 40 },
  { name: 'Sun', revenue: 7000, orders: 55 },
];

const categoryData = [
  { name: 'Furniture', value: 45 },
  { name: 'Electronics', value: 25 },
  { name: 'Decor', value: 15 },
  { name: 'Others', value: 15 },
];

const COLORS = ['#6366f1', '#a855f7', '#f43f5e', '#10b981'];

export default function AnalyticsPage() {
  return (
    <DashboardLayout>
      <div className="flex flex-col gap-8">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 className="text-4xl font-bold font-outfit mb-2">Deep Analytics</h1>
            <p className="text-foreground/40 font-inter">Advanced data insights and performance metrics.</p>
          </div>
          
          <button className="flex items-center justify-center gap-2 px-6 py-3 rounded-2xl border border-border/50 hover:bg-card/50 transition-colors font-medium">
            <Calendar size={18} />
            Last 30 Days
          </button>
        </div>

        {/* Top Metric Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          {[
            { label: 'Avg. Order Value', value: '$156.40', change: '+5.2%', positive: true, icon: DollarSign },
            { label: 'Customer Growth', value: '1,240', change: '+12.5%', positive: true, icon: Users },
            { label: 'Return Rate', value: '2.1%', change: '-0.8%', positive: true, icon: ShoppingBag },
            { label: 'Active Sessions', value: '4,892', change: '+18.4%', positive: true, icon: BarChart3 },
          ].map((item, idx) => (
            <div key={idx} className="glass-card p-6 rounded-3xl relative overflow-hidden group">
              <div className="flex justify-between items-start mb-2">
                <div className="p-3 rounded-2xl bg-primary/10 text-primary">
                  <item.icon size={20} />
                </div>
                <span className={`text-xs font-bold px-2 py-1 rounded-lg ${item.positive ? 'bg-emerald-500/10 text-emerald-500' : 'bg-rose-500/10 text-rose-500'}`}>
                  {item.change}
                </span>
              </div>
              <p className="text-sm text-foreground/40 font-medium mb-1">{item.label}</p>
              <h3 className="text-2xl font-bold font-outfit">{item.value}</h3>
            </div>
          ))}
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {/* Revenue Area Chart */}
          <div className="glass-card rounded-[2rem] p-8">
            <h3 className="text-xl font-bold font-outfit mb-8">Revenue Stream</h3>
            <div className="h-[350px]">
              <ResponsiveContainer width="100%" height="100%">
                <AreaChart data={data}>
                  <defs>
                    <linearGradient id="colorRev" x1="0" y1="0" x2="0" y2="1">
                      <stop offset="5%" stopColor="#6366f1" stopOpacity={0.3}/>
                      <stop offset="95%" stopColor="#6366f1" stopOpacity={0}/>
                    </linearGradient>
                  </defs>
                  <XAxis dataKey="name" hide />
                  <YAxis hide />
                  <Tooltip 
                    contentStyle={{ backgroundColor: 'rgba(15, 23, 42, 0.9)', borderRadius: '16px', border: 'none', backdropFilter: 'blur(10px)' }}
                  />
                  <Area type="monotone" dataKey="revenue" stroke="#6366f1" strokeWidth={4} fill="url(#colorRev)" />
                </AreaChart>
              </ResponsiveContainer>
            </div>
          </div>

          {/* Sales by Category Pie Chart */}
          <div className="glass-card rounded-[2rem] p-8">
            <h3 className="text-xl font-bold font-outfit mb-8 text-center">Sales by Category</h3>
            <div className="h-[350px]">
              <ResponsiveContainer width="100%" height="100%">
                <PieChart>
                  <Pie
                    data={categoryData}
                    cx="50%"
                    cy="50%"
                    innerRadius={80}
                    outerRadius={120}
                    paddingAngle={8}
                    dataKey="value"
                  >
                    {categoryData.map((entry, index) => (
                      <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                    ))}
                  </Pie>
                  <Tooltip />
                </PieChart>
              </ResponsiveContainer>
            </div>
            <div className="flex justify-center gap-6 mt-4">
              {categoryData.map((item, i) => (
                <div key={i} className="flex items-center gap-2">
                  <div className="w-3 h-3 rounded-full" style={{ backgroundColor: COLORS[i] }} />
                  <span className="text-xs font-bold text-foreground/60">{item.name}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </DashboardLayout>
  );
}
