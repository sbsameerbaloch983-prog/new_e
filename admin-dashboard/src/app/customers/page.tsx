"use client";

import React, { useState, useEffect } from 'react';
import { DashboardLayout } from '@/components/DashboardLayout';
import { 
  Search, 
  MoreVertical,
  Mail,
  Phone,
  MapPin,
  Calendar,
  UserPlus,
  Star,
  Loader2
} from 'lucide-react';
import { cn } from '@/lib/utils';
import { motion } from 'framer-motion';
import { api } from '@/lib/api-service';

export default function CustomersPage() {
  const [customers, setCustomers] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [searchQuery, setSearchQuery] = useState('');

  useEffect(() => {
    loadCustomers();
  }, []);

  const loadCustomers = async () => {
    try {
      setLoading(true);
      const data = await api.customers.getAll();
      setCustomers(data);
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const filteredCustomers = customers.filter(c => 
    c.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
    c.email.toLowerCase().includes(searchQuery.toLowerCase())
  );

  return (
    <DashboardLayout>
      <div className="flex flex-col gap-8">
        <div className="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <h1 className="text-4xl font-bold font-outfit mb-2">Neural Subjects</h1>
            <p className="text-foreground/40 font-inter">Manage and view your system users.</p>
          </div>
          
          <div className="flex items-center gap-3 w-full md:w-auto">
            <div className="relative group flex-1 md:w-64">
              <Search className="absolute left-4 top-1/2 -translate-y-1/2 text-foreground/40 group-focus-within:text-primary transition-colors" size={18} />
              <input 
                type="text" 
                placeholder="Search subjects..."
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                className="w-full bg-background/50 border border-border/50 rounded-2xl py-2.5 pl-12 pr-4 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary/50 transition-all text-sm font-inter"
              />
            </div>
            <button className="flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-primary text-white hover:bg-primary-hover shadow-lg shadow-primary/30 transition-all font-medium">
              <UserPlus size={18} />
              New Subject
            </button>
          </div>
        </div>

        {loading ? (
          <div className="flex flex-col items-center justify-center py-20 gap-4">
            <Loader2 className="w-12 h-12 text-primary animate-spin" />
            <p className="text-foreground/40 font-inter">Indexing neural identities...</p>
          </div>
        ) : error ? (
          <div className="p-20 text-center glass-card">
            <p className="text-red-500 mb-4">{error}</p>
            <button onClick={loadCustomers} className="text-primary hover:underline">Re-initialize</button>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            {filteredCustomers.map((customer) => (
              <motion.div
                key={customer.id}
                initial={{ opacity: 0, y: 20 }}
                animate={{ opacity: 1, y: 0 }}
                whileHover={{ y: -5 }}
                className="glass-card p-6 rounded-[2rem] text-center shadow-2xl border-secondary border-opacity-10"
              >
                <div className="w-20 h-20 rounded-2xl bg-primary/10 mx-auto mb-4 overflow-hidden ring-4 ring-primary/10">
                  <img src={`https://api.dicebear.com/7.x/avataaars/svg?seed=${customer.name}`} alt={customer.name} className="w-full h-full object-cover" />
                </div>
                <h3 className="text-xl font-bold font-outfit mb-1">{customer.name}</h3>
                <p className="text-sm text-foreground/40 mb-4">{customer.email}</p>
                
                <div className="flex justify-center gap-1 text-ai mb-6">
                  {[...Array(5)].map((_, i) => (
                    <Star key={i} size={14} fill={i < 4 ? "currentColor" : "none"} />
                  ))}
                </div>

                <div className="grid grid-cols-2 gap-4 pt-6 border-t border-border/50">
                  <div>
                    <span className="text-[10px] font-bold text-foreground/40 uppercase tracking-widest">Total Contribution</span>
                    <p className="font-bold font-outfit text-primary">${parseFloat(customer.orders_sum_total_amount || 0).toLocaleString()}</p>
                  </div>
                  <div>
                    <span className="text-[10px] font-bold text-foreground/40 uppercase tracking-widest">Cycles</span>
                    <p className="font-bold font-outfit">{customer.orders_count}</p>
                  </div>
                </div>
                
                <button className="w-full mt-6 py-3 rounded-xl bg-foreground/5 hover:bg-foreground/10 transition-colors text-sm font-bold">
                  View Data
                </button>
              </motion.div>
            ))}
            {filteredCustomers.length === 0 && (
              <div className="col-span-full py-20 text-center glass-card">
                <p className="text-foreground/40 font-inter">No neural subjects found matching your criteria.</p>
              </div>
            )}
          </div>
        )}
      </div>
    </DashboardLayout>
  );
}
