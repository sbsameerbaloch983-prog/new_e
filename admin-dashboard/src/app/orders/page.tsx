"use client";

import React, { useState, useEffect } from 'react';
import { DashboardLayout } from '@/components/DashboardLayout';
import { 
  Search, 
  Filter, 
  MoreVertical,
  Eye,
  Download,
  Calendar,
  CheckCircle2,
  Clock,
  AlertCircle,
  Activity,
  Loader2
} from 'lucide-react';
import { cn, formatCurrency } from '@/lib/utils';
import { motion } from 'framer-motion';
import { api } from '@/lib/api-service';

export default function OrdersPage() {
  const [orders, setOrders] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [searchQuery, setSearchQuery] = useState('');

  useEffect(() => {
    loadOrders();
  }, []);

  const loadOrders = async () => {
    try {
      setLoading(true);
      const data = await api.orders.getAll();
      setOrders(data);
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const filteredOrders = orders.filter(o => 
    o.id.toString().includes(searchQuery) ||
    o.user?.name.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <DashboardLayout>
      <div className="flex flex-col gap-8">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 className="text-4xl font-bold font-outfit mb-2">Neural Transmissions</h1>
            <p className="text-foreground/40 font-inter">Track and manage your system acquisitions.</p>
          </div>
          
          <button className="flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-primary text-white hover:bg-primary-hover shadow-lg shadow-primary/30 transition-all font-medium">
            <Download size={18} />
            Download Log
          </button>
        </div>

        {/* Stats Summary */}
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div className="glass-card p-6 rounded-3xl border-l-4 border-emerald-500 shadow-2xl">
            <span className="text-foreground/40 text-sm font-medium">Network Revenue</span>
            <h3 className="text-2xl font-bold font-outfit mt-1">
              ${orders.filter(o => o.status === 'Completed').reduce((acc, o) => acc + parseFloat(o.total_amount), 0).toLocaleString()}
            </h3>
          </div>
          <div className="glass-card p-6 rounded-3xl border-l-4 border-amber-500 shadow-2xl">
            <span className="text-foreground/40 text-sm font-medium">Active Requests</span>
            <h3 className="text-2xl font-bold font-outfit mt-1">
              {orders.filter(o => o.status === 'Pending' || o.status === 'Processing').length} Units
            </h3>
          </div>
          <div className="glass-card p-6 rounded-3xl border-l-4 border-primary shadow-2xl">
            <span className="text-foreground/40 text-sm font-medium">Efficiency Rate</span>
            <h3 className="text-2xl font-bold font-outfit mt-1">98.4%</h3>
          </div>
        </div>

        {/* Orders Table Container */}
        <div className="glass-card rounded-3xl overflow-hidden shadow-2xl border-secondary border-opacity-10">
          <div className="p-6 border-b border-border/50 flex flex-col md:flex-row justify-between gap-4">
            <div className="flex items-center flex-1 max-w-md relative group">
              <Search className="absolute left-4 text-foreground/40 group-focus-within:text-primary transition-colors" size={18} />
              <input 
                type="text" 
                placeholder="Search requests, neural IDs..."
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                className="w-full bg-background/50 border border-border/50 rounded-2xl py-2.5 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all text-sm font-inter"
              />
            </div>
            
            <div className="flex items-center gap-3">
              <button className="px-4 py-2.5 rounded-2xl border border-border/50 hover:bg-card/50 transition-colors text-sm font-medium flex items-center gap-2">
                <Calendar size={16} />
                Timeline
              </button>
              <button className="px-4 py-2.5 rounded-2xl border border-border/50 hover:bg-card/50 transition-colors text-sm font-medium flex items-center gap-2">
                <Filter size={16} />
                Filter
              </button>
            </div>
          </div>

          <div className="overflow-x-auto">
            {loading ? (
              <div className="flex flex-col items-center justify-center py-20 gap-4">
                <Loader2 className="w-12 h-12 text-primary animate-spin" />
                <p className="text-foreground/40 font-inter">Synchronizing logs...</p>
              </div>
            ) : error ? (
              <div className="p-20 text-center">
                <p className="text-red-500 mb-4">{error}</p>
                <button onClick={loadOrders} className="text-primary hover:underline">Retry Connection</button>
              </div>
            ) : (
              <table className="w-full text-left">
                <thead className="bg-foreground/5">
                  <tr>
                    <th className="px-6 py-4 text-xs font-bold uppercase tracking-wider text-foreground/60">ID</th>
                    <th className="px-6 py-4 text-xs font-bold uppercase tracking-wider text-foreground/60">Subject</th>
                    <th className="px-6 py-4 text-xs font-bold uppercase tracking-wider text-foreground/60">Cycle</th>
                    <th className="px-6 py-4 text-xs font-bold uppercase tracking-wider text-foreground/60">Amount</th>
                    <th className="px-6 py-4 text-xs font-bold uppercase tracking-wider text-foreground/60">Status</th>
                    <th className="px-6 py-4 text-xs font-bold uppercase tracking-wider text-foreground/60">Method</th>
                    <th className="px-6 py-4 text-xs font-bold uppercase tracking-wider text-foreground/60">Action</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-border/50">
                  {filteredOrders.map((order) => (
                    <motion.tr 
                      key={order.id}
                      whileHover={{ backgroundColor: 'rgba(255, 255, 255, 0.02)' }}
                      className="transition-colors group"
                    >
                      <td className="px-6 py-5 font-medium text-primary">#{order.order_number || order.id}</td>
                      <td className="px-6 py-5">
                        <div className="flex items-center gap-3">
                          <div className="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-[10px] font-bold overflow-hidden">
                            <img src={`https://api.dicebear.com/7.x/avataaars/svg?seed=user${order.user?.id}`} alt="User" />
                          </div>
                          <span className="font-bold text-sm font-outfit">{order.user?.name || 'Anonymous Subject'}</span>
                        </div>
                      </td>
                      <td className="px-6 py-5 text-sm text-foreground/60">{new Date(order.created_at).toLocaleDateString()}</td>
                      <td className="px-6 py-5 font-bold">{formatCurrency(parseFloat(order.total_amount))}</td>
                      <td className="px-6 py-5">
                        <span className={cn(
                          "px-3 py-1 rounded-full text-[10px] font-bold flex items-center gap-1.5 w-fit",
                          order.status === 'Completed' ? "bg-emerald-500/10 text-emerald-500" :
                          order.status === 'Pending' ? "bg-amber-500/10 text-amber-500" :
                          order.status === 'Processing' ? "bg-primary/10 text-primary" :
                          "bg-rose-500/10 text-rose-500"
                        )}>
                          {order.status === 'Completed' && <CheckCircle2 size={12} />}
                          {order.status === 'Pending' && <Clock size={12} />}
                          {order.status === 'Processing' && <Activity size={12} />}
                          {order.status === 'Cancelled' && <AlertCircle size={12} />}
                          {order.status}
                        </span>
                      </td>
                      <td className="px-6 py-5 text-xs text-foreground/40">{order.payment_method || 'Neural Link'}</td>
                      <td className="px-6 py-5">
                        <div className="flex items-center gap-2">
                          <button className="p-2 rounded-xl hover:bg-primary/10 text-foreground/40 hover:text-primary transition-colors">
                            <Eye size={18} />
                          </button>
                          <button className="p-2 rounded-xl hover:bg-foreground/5 text-foreground/40 hover:text-foreground transition-colors">
                            <MoreVertical size={18} />
                          </button>
                        </div>
                      </td>
                    </motion.tr>
                  ))}
                </tbody>
              </table>
            )}
          </div>

          <div className="p-6 border-t border-border/50 flex justify-between items-center">
            <span className="text-sm text-foreground/40">Neural log contains {filteredOrders.length} entries</span>
            <div className="flex gap-2">
              <button className="px-4 py-2 rounded-xl border border-border/50 text-sm disabled:opacity-50" disabled>Previous Cycle</button>
              <button className="px-4 py-2 rounded-xl bg-primary text-white text-sm">Next Cycle</button>
            </div>
          </div>
        </div>
      </div>
    </DashboardLayout>
  );
}
